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
 * Arabic strings.
 *
 * @package    local_hyperstack
 * @copyright  2026 Hyperstack Inc.
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apierror'] = 'Hyperstack: {$a}';
$string['coursenav'] = 'اعتمادات Hyperstack';
$string['error:groups'] = 'تعذّر تحميل مجموعات الاعتمادات من Hyperstack: {$a}';
$string['error:invalidkey'] = 'لم يقبل Hyperstack مفتاح API. تحقق من المفتاح في إعدادات المكون الإضافي.';
$string['error:lowbalance'] = 'لم يتبقَّ أي رصيد في حساب Hyperstack. سيحاول Moodle مرة أخرى لاحقًا.';
$string['error:network'] = 'تعذّر الوصول إلى Hyperstack. سيحاول Moodle مرة أخرى لاحقًا.';
$string['error:notconfigured'] = 'لم يتم حفظ أي مفتاح API لـ Hyperstack. أضف مفتاحًا في إعدادات المكون الإضافي.';
$string['error:notconnected'] = 'هذا الموقع غير متصل بـ Hyperstack بعد. يجب أن يضيف مدير الموقع مفتاح API.';
$string['error:server'] = 'ردّ Hyperstack بخطأ (HTTP {$a}).';
$string['error:unreadablekey'] = 'تتعذّر قراءة مفتاح API المحفوظ: تغيّر مفتاح التشفير الخاص بالموقع أو لا يستطيع خادم الويب قراءته. أدخل مفتاح API مرة أخرى في إعدادات المكون الإضافي.';
$string['exists'] = 'لدى المتعلم بالفعل اعتماد من هذه المجموعة في Hyperstack، لذا لم يُرسَل اعتماد جديد.';
$string['hyperstack:manage'] = 'إدارة اعتمادات Hyperstack في مقرر دراسي';
$string['mapping:gone'] = '{$a} (لم يعد موجودًا في Hyperstack)';
$string['mapping:groups'] = 'مجموعات الاعتمادات';
$string['mapping:help'] = 'عندما يُكمل متعلم هذا المقرر الدراسي، يُصدر Hyperstack اعتمادًا من كل مجموعة تحددها ويرسله إلى المتعلم بالبريد الإلكتروني.';
$string['mapping:nogroups'] = 'لا توجد مجموعات اعتمادات في حساب Hyperstack. أنشئ مجموعة في Hyperstack أولًا.';
$string['mapping:saved'] = 'تم حفظ مجموعات الاعتمادات.';
$string['past:button'] = 'الإصدار لمن أكملوا سابقًا';
$string['past:help'] = 'المتعلمون الذين أكملوا هذا المقرر الدراسي من قبل: {$a}. لا يُرسَل اعتماد آخر إلى المتعلمين الذين لديهم بالفعل اعتماد من هذه المجموعات عبر هذا المقرر الدراسي.';
$string['past:queued'] = 'الاعتمادات في قائمة الانتظار: {$a}. سيتم إرسالها خلال الدقائق القادمة.';
$string['past:title'] = 'المتعلمون الذين أكملوا سابقًا';
$string['pluginname'] = 'Hyperstack Credentials';
$string['privacy:metadata:hyperstack'] = 'لإصدار اعتماد، تُرسَل بيانات المتعلم إلى Hyperstack، الذي ينشئ الاعتماد ويرسله إلى المتعلم بالبريد الإلكتروني.';
$string['privacy:metadata:hyperstack:email'] = 'عنوان البريد الإلكتروني للمتعلم، الذي يُرسَل إليه الاعتماد.';
$string['privacy:metadata:hyperstack:fullname'] = 'الاسم الكامل للمتعلم، الذي يظهر على الاعتماد.';
$string['privacy:metadata:issue'] = 'الاعتمادات الصادرة لكل متعلم في كل مقرر دراسي، ونتيجة الإصدار.';
$string['privacy:metadata:issue:courseid'] = 'المقرر الدراسي الذي أكمله المتعلم.';
$string['privacy:metadata:issue:credentialurl'] = 'عنوان الاعتماد الصادر.';
$string['privacy:metadata:issue:grouptitle'] = 'مجموعة الاعتمادات في Hyperstack.';
$string['privacy:metadata:issue:message'] = 'سبب عدم إصدار الاعتماد، إن لم يتم إصداره.';
$string['privacy:metadata:issue:status'] = 'ما إذا كان الاعتماد قد صدر.';
$string['privacy:metadata:issue:timecreated'] = 'وقت إضافة الاعتماد إلى قائمة الانتظار.';
$string['privacy:metadata:issue:timemodified'] = 'آخر وقت تغيّرت فيه الحالة.';
$string['privacy:metadata:issue:userid'] = 'المتعلم.';
$string['privacy:path'] = 'اعتمادات Hyperstack';
$string['report:back'] = 'العودة إلى مجموعات الاعتمادات';
$string['report:details'] = 'التفاصيل';
$string['report:empty'] = 'لا توجد اعتمادات بعد. تظهر هنا عندما يُكمل المتعلمون المقرر الدراسي.';
$string['report:group'] = 'مجموعة الاعتمادات';
$string['report:learner'] = 'المتعلم';
$string['report:open'] = 'عرض من حصلوا على اعتماد';
$string['report:retried'] = 'تمت إعادته إلى قائمة الانتظار.';
$string['report:retry'] = 'إعادة المحاولة';
$string['report:status'] = 'الحالة';
$string['report:title'] = 'الاعتمادات الصادرة';
$string['report:updated'] = 'تاريخ التحديث';
$string['report:view'] = 'عرض الاعتماد';
$string['settings:apikey'] = 'مفتاح API';
$string['settings:apikey_desc'] = 'في Hyperstack، افتح الإعدادات → المطورون وأنشئ مفتاح API. يُخزَّن المفتاح مشفّرًا.';
$string['settings:apiurl'] = 'عنوان API';
$string['settings:apiurl_desc'] = 'اترك هذه القيمة كما هي ما لم يطلب منك دعم Hyperstack تغييرها.';
$string['settings:intro'] = 'أصدِر شهادات وشارات Hyperstack عندما يُكمل المتعلمون مقررًا دراسيًا. يلزم وجود حساب Hyperstack، وتغطي خطته المجانية ما يصل إلى 20 مستلمًا. بعد حفظ مفتاح API، <a href="{$a}">اختبر الاتصال</a>. بعد ذلك يختار المعلمون مجموعات الاعتمادات في كل مقرر دراسي من المزيد → اعتمادات Hyperstack. يُحتسب إكمال المقرر الدراسي بواسطة cron، لذا يجب أن يعمل cron.';
$string['settings:open'] = 'افتح إعدادات المكون الإضافي.';
$string['skip:unmapped'] = 'لم تعد مجموعة الاعتمادات محددة لهذا المقرر الدراسي.';
$string['skip:userdeleted'] = 'تم حذف حساب المتعلم.';
$string['skip:usersuspended'] = 'حساب المتعلم معلّق.';
$string['status:exists'] = 'حصل عليه سابقًا';
$string['status:failed'] = 'فشل';
$string['status:issued'] = 'تم الإصدار';
$string['status:queued'] = 'في قائمة الانتظار';
$string['status:retrying'] = 'جارٍ إعادة المحاولة';
$string['status:skipped'] = 'تم التخطي';
$string['task:issue'] = 'إصدار اعتماد Hyperstack';
$string['test:failed'] = 'فشل الاتصال. {$a}';
$string['test:ok'] = 'تم الاتصال بحساب Hyperstack "{$a->name}". الرصيد المتبقي: {$a->credits}.';
$string['test:title'] = 'اختبار الاتصال بـ Hyperstack';
$string['warn:completiondisabled'] = 'تتبع الإكمال غير مفعّل في هذا المقرر الدراسي، لذا لا تُصدَر أي اعتمادات. فعّله في إعدادات المقرر الدراسي.';
$string['warn:nocriteria'] = 'لا توجد شروط إكمال لهذا المقرر الدراسي، لذا لا تُصدَر أي اعتمادات. <a href="{$a}">حدّد شروط إكمال المقرر الدراسي</a>.';
