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

$string['amount'] = 'المبلغ';
$string['callback'] = 'رابط الإشعارات (Callback URL)';
$string['callback_help'] = 'ترسل فوري إشعارات الدفع إلى هذا العنوان. انسخه إلى حساب التاجر في فوري. ترسله الإضافة أيضًا مع كل طلب دفع.';
$string['check_all_status'] = 'فحص حالة المحدد';
$string['check_status'] = 'فحص الحالة';
$string['checkcron'] = 'الفحص في المهام المجدولة (غير مستخدم)';
$string['checkcron_desc'] = 'هذا الإعداد ليس له أي تأثير. المهمة المجدولة «فحص الطلبات المعلقة» تعمل كل 4 ساعات سواء حُدد أو لم يُحدد. لإيقافها عطّل المهمة من صفحة المهام المجدولة.';
$string['checkpendingtask'] = 'فحص الطلبات المعلقة';
$string['checkstatus'] = 'فحص الحالة';
$string['component'] = 'المكوّن';
$string['component_paymentarea'] = 'المكوّن | منطقة الدفع';
$string['copylink'] = 'نسخ الرابط';
$string['fawry:viewreport'] = 'عرض تقارير فوري';
$string['fawryreferences'] = 'أرقام فوري المرجعية الخاصة بي';
$string['fawryreport'] = 'تقرير فوري';
$string['gatewaydescription'] = 'ادفع برقم مرجعي من فوري';
$string['gatewayname'] = 'فوري';
$string['hashcode'] = 'مفتاح التشفير (Secure key)';
$string['hashcode_help'] = 'المفتاح السري من حساب التاجر في فوري. يُستخدم لتوقيع كل طلب والتحقق من كل إشعار دفع. احتفظ به سرًا.';
$string['itemid'] = 'رقم العنصر';
$string['localorderid'] = 'رقم الطلب في الموقع';
$string['merchantid'] = 'كود التاجر';
$string['merchantid_help'] = 'كود التاجر من حساب التاجر في فوري.';
$string['no_phone'] = 'أدخل رقم هاتف محمول مصري للحصول على الرقم المرجعي.';
$string['order'] = 'الطلب';
$string['order_id'] = 'رقم الطلب (المرسل إلى فوري)';
$string['orders_report'] = 'تقرير طلبات فوري';
$string['payment_completed'] = 'اكتمل الدفع';
$string['payment_successful'] = 'تم الدفع بنجاح';
$string['paymentarea'] = 'منطقة الدفع';
$string['paymentid'] = 'رقم الدفعة';
$string['phone'] = 'رقم الهاتف المحمول';
$string['phone_help'] = 'رقم محمول مصري من 11 رقمًا يبدأ بـ 010 أو 011 أو 012 أو 015. يُرسل إلى فوري مع طلب الدفع ولا يُحفظ في ملفك الشخصي.';
$string['pluginname'] = 'الدفع عبر فوري';
$string['pluginname_desc'] = 'استقبل المدفوعات بالجنيه المصري عبر فوري: يحصل المشتري على رقم مرجعي ويدفعه لدى فوري.';
$string['privacy:metadata:paygw_fawry'] = 'بيانات المستخدم المرسلة إلى فوري للدفع';
$string['privacy:metadata:paygw_fawry:email'] = 'البريد الإلكتروني للمستخدم';
$string['privacy:metadata:paygw_fawry:fullname'] = 'الاسم الكامل للمستخدم';
$string['privacy:metadata:paygw_fawry:phone'] = 'رقم الهاتف المحمول للمستخدم';
$string['privacy:metadata:paygw_fawry_orders'] = 'الطلبات المنشأة عبر فوري';
$string['privacy:metadata:paygw_fawry_orders:reference'] = 'رقم فوري المرجعي';
$string['privacy:metadata:paygw_fawry_orders:userid'] = 'رقم المستخدم';
$string['refamount'] = 'ادفع مبلغ';
$string['reference'] = 'الرقم المرجعي';
$string['reference_bill_reference'] = 'رقم فوري المرجعي';
$string['reference_error'] = 'حدث خطأ أثناء طلب الرقم المرجعي';
$string['reference_key'] = 'الرقم المرجعي';
$string['reference_process_help'] = 'توجه إلى أقرب منفذ فوري واطلب الدفع عن طريق فوري وأعطهم هذا الرقم المرجعي.';
$string['referenceinnav'] = 'الأرقام المرجعية في شريط التنقل (غير مستخدم)';
$string['referenceinnav_desc'] = 'هذا الإعداد ليس له أي تأثير. اتركه غير محدد.';
$string['staging'] = 'وضع الاختبار (خادم فوري التجريبي)';
$string['staging_help'] = 'يرسل الطلبات إلى خادم فوري التجريبي بدلًا من الخادم الفعلي. استخدمه مع بيانات تاجر تجريبية. ألغِ تحديده لاستقبال مدفوعات حقيقية.';
$string['status'] = 'الحالة';
$string['timemodified'] = 'وقت التعديل';
$string['unknown_error'] = 'خطأ غير معروف';
$string['validto'] = 'صالح حتى';
