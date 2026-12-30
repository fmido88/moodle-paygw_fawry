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

use core_payment\helper;

/**
 * A payment is delivered once, however many times its confirmation is received.
 *
 * @package    paygw_fawry
 * @category   test
 * @copyright  2026 Mohammad Farouk <phun.for.physics@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \paygw_fawry\order
 */
final class repeated_confirmation_test extends \advanced_testcase {
    /**
     * Create an unpaid order of a new user for a course that costs 100.
     * @return int the order id
     */
    private function create_order(): int {
        global $CFG, $DB;
        require_once($CFG->libdir . '/enrollib.php');

        $this->resetAfterTest();
        $this->redirectMessages();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        $account = $this->getDataGenerator()->get_plugin_generator('core_payment')
            ->create_payment_account(['gateways' => 'fawry']);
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
            'status'       => 'pending',
            'timecreated'  => time(),
            'timemodified' => time(),
        ]);
    }

    /**
     * Two requests load the unpaid order, then both confirm the payment.
     */
    public function test_delivered_once(): void {
        global $DB;
        $orderid = $this->create_order();

        $first = new order($orderid);
        $second = new order($orderid);
        $first->payment_complete();
        $second->payment_complete();

        $this->assertSame('success', $second->get_status());
        $this->assertEquals(1, $DB->count_records('payments', ['gateway' => 'fawry']));
        $this->assertEquals('success', $DB->get_field('paygw_fawry_orders', 'status', ['id' => $orderid]));

        // The confirmation is received again later.
        (new order($orderid))->payment_complete();
        $this->assertEquals(1, $DB->count_records('payments', ['gateway' => 'fawry']));
    }

    /**
     * The saved amount is the price, unless Fawry reports less.
     */
    public function test_saved_amount(): void {
        global $DB;
        foreach ([[null, 100], [0, 100], [100, 100], [120, 100], [60, 60]] as [$reported, $expected]) {
            $orderid = $this->create_order();
            (new order($orderid))->payment_complete(false, $reported);
            $paymentid = $DB->get_field('paygw_fawry_orders', 'paymentid', ['id' => $orderid]);
            $this->assertEquals($expected, $DB->get_field('payments', 'amount', ['id' => $paymentid]));
            if ($reported == 60) {
                $this->assertDebuggingCalled();
            }
        }
    }

    /**
     * A late message about the unpaid order does not replace the status of a paid one.
     */
    public function test_late_status(): void {
        global $DB;
        $orderid = $this->create_order();
        (new order($orderid))->payment_complete();

        foreach (['NEW', 'unpaid', 'pending', 'EXPIRED', 'failed'] as $status) {
            (new order($orderid))->update_status($status);
            $this->assertEquals('success', $DB->get_field('paygw_fawry_orders', 'status', ['id' => $orderid]));
        }

        (new order($orderid))->update_status('REFUNDED');
        $this->assertEquals('refunded', $DB->get_field('paygw_fawry_orders', 'status', ['id' => $orderid]));

        // A paid order left with an unpaid status is repaired by the next confirmation.
        $DB->set_field('paygw_fawry_orders', 'status', 'pending', ['id' => $orderid]);
        (new order($orderid))->payment_complete();
        $this->assertEquals('success', $DB->get_field('paygw_fawry_orders', 'status', ['id' => $orderid]));
    }

    /**
     * Amounts in signatures always have two decimals and a dot.
     */
    public function test_format_amount(): void {
        $this->assertSame('1234.50', security::format_amount('1234.5'));
        $this->assertSame('100.00', security::format_amount(100));
    }

    /**
     * A failed delivery keeps the payment, and is done once by a later confirmation.
     */
    public function test_failed_delivery_retried(): void {
        global $DB;
        $orderid = $this->create_order();
        $this->preventResetByRollback();

        // Load the order, then remove the enrolment method so that the delivery fails.
        $order = new order($orderid);
        $instance = $DB->get_record('enrol', ['id' => $order->get_itemid()], '*', MUST_EXIST);
        $DB->delete_records('enrol', ['id' => $instance->id]);

        for ($i = 0; $i < 2; $i++) {
            try {
                $order->payment_complete();
                $this->fail('The delivery should fail.');
            } catch (\dml_missing_record_exception $e) {
                $this->assertFalse($DB->is_transaction_started());
            }
        }

        $this->assertEquals(1, $DB->count_records('payments', ['gateway' => 'fawry']));
        $this->assertEquals('undelivered', $DB->get_field('paygw_fawry_orders', 'status', ['id' => $orderid]));
        $this->assertEquals(0, $DB->count_records('user_enrolments', ['enrolid' => $instance->id]));

        // Late messages do not hide that the order waits for delivery.
        foreach (['pending', 'delivered', 'paid', 'expired'] as $status) {
            $order->update_status($status);
            $this->assertEquals('undelivered', $DB->get_field('paygw_fawry_orders', 'status', ['id' => $orderid]));
        }

        $DB->import_record('enrol', $instance);
        (new order($orderid))->payment_complete();
        (new order($orderid))->payment_complete();

        $this->assertEquals(1, $DB->count_records('payments', ['gateway' => 'fawry']));
        $this->assertEquals('success', $DB->get_field('paygw_fawry_orders', 'status', ['id' => $orderid]));
        $this->assertEquals(1, $DB->count_records('user_enrolments', ['enrolid' => $instance->id]));
    }

    /**
     * A delivered order is not delivered again, even if the enrolment was removed since.
     */
    public function test_delivered_not_repeated(): void {
        global $DB;
        $orderid = $this->create_order();
        (new order($orderid))->payment_complete();
        $DB->delete_records('user_enrolments');

        (new order($orderid))->payment_complete();
        $this->assertEquals(0, $DB->count_records('user_enrolments'));
    }

    /**
     * The pending orders task delivers a paid order without asking Fawry.
     */
    public function test_task_delivers(): void {
        global $DB;
        $orderid = $this->create_order();
        $this->preventResetByRollback();

        $order = new order($orderid);
        $instance = $DB->get_record('enrol', ['id' => $order->get_itemid()], '*', MUST_EXIST);
        $DB->delete_records('enrol', ['id' => $instance->id]);
        try {
            $order->payment_complete();
            $this->fail('The delivery should fail.');
        } catch (\dml_missing_record_exception $e) {
            $DB->import_record('enrol', $instance);
        }

        $this->expectOutputRegex('/Delivered paid order ID ' . $orderid . '/');
        (new task\check_pending())->execute();

        $this->assertEquals('success', $DB->get_field('paygw_fawry_orders', 'status', ['id' => $orderid]));
        $this->assertEquals(1, $DB->count_records('user_enrolments', ['enrolid' => $instance->id]));
    }
}
