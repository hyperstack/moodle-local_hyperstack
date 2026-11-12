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
 * Hindi strings.
 *
 * @package    local_hyperstack
 * @copyright  2026 Hyperstack Inc.
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apierror'] = 'Hyperstack: {$a}';
$string['coursenav'] = 'Hyperstack क्रेडेंशियल';
$string['error:groups'] = 'Hyperstack से क्रेडेंशियल समूह लोड नहीं हो सके: {$a}';
$string['error:invalidkey'] = 'Hyperstack ने API की स्वीकार नहीं की। प्लगइन सेटिंग्स में की जाँचें।';
$string['error:lowbalance'] = 'Hyperstack खाते में कोई क्रेडिट नहीं बचा है। Moodle बाद में फिर से कोशिश करेगा।';
$string['error:network'] = 'Hyperstack से संपर्क नहीं हो सका। Moodle बाद में फिर से कोशिश करेगा।';
$string['error:notconfigured'] = 'कोई Hyperstack API की सहेजी नहीं गई है। प्लगइन सेटिंग्स में एक की जोड़ें।';
$string['error:notconnected'] = 'यह साइट अभी Hyperstack से कनेक्ट नहीं है। किसी साइट व्यवस्थापक को API की जोड़नी होगी।';
$string['error:server'] = 'Hyperstack ने एक त्रुटि लौटाई (HTTP {$a})।';
$string['error:unreadablekey'] = 'सहेजी गई API की पढ़ी नहीं जा सकती: साइट की एन्क्रिप्शन की बदल गई है या वेब सर्वर उसे पढ़ नहीं सकता। प्लगइन सेटिंग्स में API की फिर से दर्ज करें।';
$string['exists'] = 'शिक्षार्थी के पास Hyperstack में इस समूह का क्रेडेंशियल पहले से है, इसलिए नया क्रेडेंशियल नहीं भेजा गया।';
$string['hyperstack:manage'] = 'किसी कोर्स में Hyperstack क्रेडेंशियल प्रबंधित करें';
$string['mapping:gone'] = '{$a} (अब Hyperstack में नहीं है)';
$string['mapping:groups'] = 'क्रेडेंशियल समूह';
$string['mapping:help'] = 'जब कोई शिक्षार्थी यह कोर्स पूरा करता है, तो Hyperstack आपके चुने हर समूह से एक क्रेडेंशियल जारी करता है और उसे शिक्षार्थी को ईमेल करता है।';
$string['mapping:nogroups'] = 'Hyperstack खाते में कोई क्रेडेंशियल समूह नहीं है। पहले Hyperstack में एक समूह बनाएँ।';
$string['mapping:saved'] = 'क्रेडेंशियल समूह सहेजे गए।';
$string['past:button'] = 'पहले पूरा करने वालों को जारी करें';
$string['past:help'] = 'जिन शिक्षार्थियों ने यह कोर्स पहले पूरा किया: {$a}। जिन शिक्षार्थियों के पास इस कोर्स के ज़रिए इन समूहों का क्रेडेंशियल पहले से है, उन्हें दूसरा नहीं भेजा जाता।';
$string['past:queued'] = 'कतार में जोड़े गए क्रेडेंशियल: {$a}। ये अगले कुछ मिनटों में भेजे जाएँगे।';
$string['past:title'] = 'पहले पूरा करने वाले शिक्षार्थी';
$string['pluginname'] = 'Hyperstack Credentials';
$string['privacy:metadata:hyperstack'] = 'क्रेडेंशियल जारी करने के लिए शिक्षार्थी का विवरण Hyperstack को भेजा जाता है, जो क्रेडेंशियल बनाता है और उसे शिक्षार्थी को ईमेल करता है।';
$string['privacy:metadata:hyperstack:email'] = 'शिक्षार्थी का ईमेल पता, जिस पर क्रेडेंशियल भेजा जाता है।';
$string['privacy:metadata:hyperstack:fullname'] = 'शिक्षार्थी का पूरा नाम, जो क्रेडेंशियल पर दिखता है।';
$string['privacy:metadata:issue'] = 'हर कोर्स के लिए हर शिक्षार्थी को जारी किए गए क्रेडेंशियल, और जारी करने का परिणाम।';
$string['privacy:metadata:issue:courseid'] = 'वह कोर्स जिसे शिक्षार्थी ने पूरा किया।';
$string['privacy:metadata:issue:credentialurl'] = 'जारी किए गए क्रेडेंशियल का पता।';
$string['privacy:metadata:issue:grouptitle'] = 'Hyperstack क्रेडेंशियल समूह।';
$string['privacy:metadata:issue:message'] = 'अगर क्रेडेंशियल जारी नहीं हुआ, तो उसका कारण।';
$string['privacy:metadata:issue:status'] = 'क्रेडेंशियल जारी हुआ या नहीं।';
$string['privacy:metadata:issue:timecreated'] = 'क्रेडेंशियल कब कतार में जोड़ा गया।';
$string['privacy:metadata:issue:timemodified'] = 'स्थिति पिछली बार कब बदली।';
$string['privacy:metadata:issue:userid'] = 'शिक्षार्थी।';
$string['privacy:path'] = 'Hyperstack क्रेडेंशियल';
$string['report:back'] = 'क्रेडेंशियल समूहों पर वापस जाएँ';
$string['report:details'] = 'विवरण';
$string['report:empty'] = 'अभी कोई क्रेडेंशियल नहीं है। शिक्षार्थियों के कोर्स पूरा करने पर वे यहाँ दिखेंगे।';
$string['report:group'] = 'क्रेडेंशियल समूह';
$string['report:learner'] = 'शिक्षार्थी';
$string['report:open'] = 'देखें कि किसे क्रेडेंशियल मिला';
$string['report:retried'] = 'फिर से कतार में जोड़ा गया।';
$string['report:retry'] = 'फिर से कोशिश करें';
$string['report:status'] = 'स्थिति';
$string['report:title'] = 'जारी किए गए क्रेडेंशियल';
$string['report:updated'] = 'अपडेट किया गया';
$string['report:view'] = 'क्रेडेंशियल देखें';
$string['settings:apikey'] = 'API की';
$string['settings:apikey_desc'] = 'Hyperstack में सेटिंग्स → डेवलपर खोलें और एक API की बनाएँ। इसे एन्क्रिप्ट करके रखा जाता है।';
$string['settings:apiurl'] = 'API पता';
$string['settings:apiurl_desc'] = 'जब तक Hyperstack सहायता टीम इसे बदलने को न कहे, इसे जैसा है वैसा ही रहने दें।';
$string['settings:intro'] = 'शिक्षार्थियों के कोर्स पूरा करने पर Hyperstack प्रमाणपत्र और बैज जारी करें। Hyperstack खाता ज़रूरी है; इसका मुफ़्त प्लान 20 प्राप्तकर्ताओं तक के लिए है। API की सहेजने के बाद <a href="{$a}">कनेक्शन जाँचें</a>। इसके बाद शिक्षक हर कोर्स में अधिक → Hyperstack क्रेडेंशियल में जाकर क्रेडेंशियल समूह चुनते हैं। कोर्स पूर्णता की गणना cron करता है, इसलिए cron का चलना ज़रूरी है।';
$string['settings:open'] = 'प्लगइन सेटिंग्स खोलें।';
$string['skip:unmapped'] = 'यह क्रेडेंशियल समूह अब इस कोर्स के लिए चुना हुआ नहीं है।';
$string['skip:userdeleted'] = 'शिक्षार्थी का खाता हटा दिया गया था।';
$string['skip:usersuspended'] = 'शिक्षार्थी का खाता निलंबित है।';
$string['status:exists'] = 'पहले से था';
$string['status:failed'] = 'विफल';
$string['status:issued'] = 'जारी';
$string['status:queued'] = 'कतार में';
$string['status:retrying'] = 'फिर से कोशिश हो रही है';
$string['status:skipped'] = 'छोड़ा गया';
$string['task:issue'] = 'Hyperstack क्रेडेंशियल जारी करें';
$string['test:failed'] = 'कनेक्शन विफल रहा। {$a}';
$string['test:ok'] = 'Hyperstack खाते "{$a->name}" से कनेक्ट हो गया। बचे हुए क्रेडिट: {$a->credits}।';
$string['test:title'] = 'Hyperstack कनेक्शन जाँचें';
$string['warn:completiondisabled'] = 'इस कोर्स के लिए पूर्णता ट्रैकिंग बंद है, इसलिए कोई क्रेडेंशियल जारी नहीं होता। इसे कोर्स सेटिंग्स में चालू करें।';
$string['warn:nocriteria'] = 'इस कोर्स में पूर्णता की कोई शर्त नहीं है, इसलिए कोई क्रेडेंशियल जारी नहीं होता। <a href="{$a}">कोर्स पूर्णता की शर्तें सेट करें</a>।';
