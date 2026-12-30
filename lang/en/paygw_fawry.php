<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Plugin strings are defined here.
 *
 * @package     paygw_fawry
 * @category    string
 * @copyright   2023 Mohammad Farouk <phun.for.physics@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['amount'] = 'Amount';
$string['callback'] = 'Callback URL';
$string['callback_help'] = 'Fawry sends payment notices to this address. Copy it into your Fawry merchant account. The plugin also sends it with each payment request.';
$string['check_all_status'] = 'Check status of selected';
$string['check_status'] = 'Check status';
$string['checkcron'] = 'Check in cron task (not used)';
$string['checkcron_desc'] = 'This setting has no effect. The scheduled task "Check pending orders" runs every 4 hours whether it is ticked or not. To stop it, disable that task in Scheduled tasks.';
$string['checkpendingtask'] = 'Check pending orders';
$string['checkstatus'] = 'Check status';
$string['component'] = 'Component';
$string['component_paymentarea'] = 'Component | Payment area';
$string['copylink'] = 'Copy link';
$string['fawry:viewreport'] = 'View Fawry reports';
$string['fawryreferences'] = 'My Fawry references';
$string['fawryreport'] = 'Fawry report';
$string['gatewaydescription'] = 'Pay with a Fawry reference number';
$string['gatewayname'] = 'Fawry';
$string['hashcode'] = 'Secure hash key';
$string['hashcode_help'] = 'The secure key from your Fawry merchant account. It signs each request and checks each payment notice. Keep it secret.';
$string['itemid'] = 'Item id';
$string['localorderid'] = 'Local order id';
$string['merchantid'] = 'Merchant code';
$string['merchantid_help'] = 'The merchant code from your Fawry merchant account.';
$string['no_phone'] = 'Enter an Egyptian mobile number to get your reference number.';
$string['order'] = 'Order';
$string['order_id'] = 'Order id (Merchant id)';
$string['orders_report'] = 'Fawry order report';
$string['payment_completed'] = 'Payment completed';
$string['payment_successful'] = 'Payment successful';
$string['paymentarea'] = 'Payment area';
$string['paymentid'] = 'Payment id';
$string['phone'] = 'Mobile phone number';
$string['phone_help'] = 'An Egyptian mobile number of 11 digits that starts with 010, 011, 012 or 015. It is sent to Fawry with your payment request and is not saved to your profile.';
$string['pluginname'] = 'Fawry Payment';
$string['pluginname_desc'] = 'Take payments in Egyptian pounds through Fawry: the buyer gets a reference number and pays it with Fawry.';
$string['privacy:metadata:paygw_fawry'] = 'User data sent to Fawry for payments';
$string['privacy:metadata:paygw_fawry:email'] = 'The user\'s email address';
$string['privacy:metadata:paygw_fawry:fullname'] = 'The user\'s full name';
$string['privacy:metadata:paygw_fawry:phone'] = 'The user\'s mobile phone number';
$string['privacy:metadata:paygw_fawry_orders'] = 'The orders made with Fawry';
$string['privacy:metadata:paygw_fawry_orders:reference'] = 'Fawry reference number';
$string['privacy:metadata:paygw_fawry_orders:userid'] = 'The user\'s id';
$string['refamount'] = 'Pay an amount of';
$string['reference'] = 'Reference';
$string['reference_bill_reference'] = 'Fawry reference number';
$string['reference_error'] = 'Error while trying to request reference code';
$string['reference_key'] = 'Reference number';
$string['reference_process_help'] = 'Go to the nearest Fawry outlet, ask to pay with Fawry and give this reference number.';
$string['referenceinnav'] = 'Reference in navigation (not used)';
$string['referenceinnav_desc'] = 'This setting has no effect. Leave it unticked.';
$string['staging'] = 'Test mode (Fawry staging)';
$string['staging_help'] = 'Sends requests to Fawry\'s staging server instead of the live one. Use it with staging merchant details. Untick it to take real payments.';
$string['status'] = 'Status';
$string['timemodified'] = 'Time modified';
$string['unknown_error'] = 'Unknown error';
$string['validto'] = 'Valid to';
