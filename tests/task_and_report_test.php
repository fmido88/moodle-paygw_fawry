<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace paygw_fawry;

use core_reportbuilder\system_report_factory;
use paygw_fawry\reportbuilder\local\systemreports\orders;

/**
 * Which orders the task checks, and who can see the report.
 *
 * @package    paygw_fawry
 * @category   test
 * @copyright  2026 Mohammad Farouk
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \paygw_fawry\task\check_pending
 * @covers     \paygw_fawry\reportbuilder\local\systemreports\orders
 * @covers     \paygw_fawry\hook_callback
 */
final class task_and_report_test extends \advanced_testcase {
    /**
     * Create a "new" order for a course that costs 100.
     * @param int|null $reference the Fawry reference number
     * @param int $age in seconds
     * @return int the order id
     */
    private function create_order(?int $reference, int $age = 0): int {
        global $CFG, $DB;
        require_once($CFG->libdir . '/enrollib.php');
        require_once($CFG->libdir . '/filelib.php');

        $this->redirectMessages();
        // The gateway configuration is only read for an enabled gateway.
        \core\plugininfo\paygw::enable_plugin('fawry', 1);
        $user = $this->getDataGenerator()->create_user();
        $account = $this->getDataGenerator()->get_plugin_generator('core_payment')
            ->create_payment_account(['gateways' => 'fawry']);
        $DB->set_field('payment_gateways', 'config', json_encode([
            'merchantid' => 'test', 'hashcode' => 'test', 'staging' => true,
        ]), ['accountid' => $account->get('id')]);
        $course = $this->getDataGenerator()->create_course();
        $itemid = enrol_get_plugin('fee')->add_instance($course, [
            'customint1' => $account->get('id'),
            'cost'       => 100,
            'currency'   => 'EGP',
            'roleid'     => $DB->get_field('role', 'id', ['shortname' => 'student']),
        ]);

        return $DB->insert_record('paygw_fawry_orders', (object)[
            'itemid'       => $itemid,
            'component'    => 'enrol_fee',
            'paymentarea'  => 'fee',
            'userid'       => $user->id,
            'status'       => 'new',
            'reference'    => $reference,
            'timecreated'  => time() - $age,
            'timemodified' => time() - $age,
        ]);
    }

    /**
     * A new order with a reference is checked, so a lost callback does not lose the payment.
     */
    public function test_task_checks_new_order(): void {
        global $DB;
        $this->resetAfterTest();
        $this->preventResetByRollback();
        $orderid = $this->create_order(123456);
        \curl::mock_response(json_encode(['statusCode' => 200, 'orderStatus' => 'PAID', 'orderAmount' => 100]));

        $this->expectOutputRegex('/Checked order ID ' . $orderid . '/');
        (new task\check_pending())->execute();

        $this->assertEquals('success', $DB->get_field('paygw_fawry_orders', 'status', ['id' => $orderid]));
    }

    /**
     * An order whose reference was never received is found by its id and delivered.
     */
    public function test_task_checks_order_without_reference(): void {
        global $DB;
        $this->resetAfterTest();
        $this->preventResetByRollback();
        $orderid = $this->create_order(null, 3 * DAYSECS);
        \curl::mock_response(json_encode(['statusCode' => 200, 'orderStatus' => 'PAID', 'orderAmount' => 100,
            'fawryRefNumber' => 123458]));

        $this->expectOutputRegex('/Checked order ID ' . $orderid . '/');
        (new task\check_pending())->execute();

        $this->assertEquals('success', $DB->get_field('paygw_fawry_orders', 'status', ['id' => $orderid]));
        $this->assertEquals(123458, $DB->get_field('paygw_fawry_orders', 'reference', ['id' => $orderid]));
    }

    /**
     * Old orders are not asked about: after 4 days without a reference, after 10 days with one.
     */
    public function test_task_skips_orders(): void {
        global $DB;
        $this->resetAfterTest();
        $ids = [$this->create_order(null, 5 * DAYSECS), $this->create_order(123457, 11 * DAYSECS)];

        $this->expectOutputRegex('/No pending orders found/');
        (new task\check_pending())->execute();

        foreach ($ids as $id) {
            $this->assertEquals('new', $DB->get_field('paygw_fawry_orders', 'status', ['id' => $id]));
        }
    }

    /**
     * The capability opens the report, without filters on contact details the role cannot see.
     */
    public function test_report_access(): void {
        $this->resetAfterTest();
        $context = \context_system::instance();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        try {
            system_report_factory::create(orders::class, $context);
            $this->fail('The report should not open.');
        } catch (\core_reportbuilder\exception\report_access_exception $e) {
            $this->assertNotEmpty($e->getMessage());
        }

        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('paygw/fawry:viewreport', CAP_ALLOW, $roleid, $context);
        role_assign($roleid, $user->id, $context);
        $filters = system_report_factory::create(orders::class, $context)->get_filters();
        $this->assertArrayHasKey('user:fullname', $filters);
        foreach (['user:username', 'user:email', 'user:phone1', 'user:phone2'] as $name) {
            $this->assertArrayNotHasKey($name, $filters);
        }

        $this->setAdminUser();
        $filters = system_report_factory::create(orders::class, $context)->get_filters();
        $this->assertArrayHasKey('user:email', $filters);
    }

    /**
     * The report names a plugin that was paid for even after it is uninstalled.
     */
    public function test_component_name(): void {
        $entity = \paygw_fawry\reportbuilder\local\entities\order::class;
        $this->assertSame(get_string('pluginname', 'enrol_fee'), $entity::component_name('enrol_fee'));
        $this->assertSame('enrol_gone', $entity::component_name('enrol_gone'));
        $this->assertDebuggingNotCalled();
    }

    /**
     * The navigation link needs the setting and the capability.
     */
    public function test_navigation_link(): void {
        $this->resetAfterTest();
        $link = function (): bool {
            $page = new \moodle_page();
            $page->set_url('/');
            $view = new \core\navigation\views\primary($page);
            hook_callback::add_reports_to_nav(new \core\hook\navigation\primary_extend($view));
            return (bool)$view->get('paygw_fawry_report');
        };

        $this->setAdminUser();
        $this->assertFalse($link());
        set_config('referenceinnav', 1, 'paygw_fawry');
        $this->assertTrue($link());
        $this->setUser($this->getDataGenerator()->create_user());
        $this->assertFalse($link());
    }
}
