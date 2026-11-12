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
 * Tamil strings.
 *
 * @package    local_hyperstack
 * @copyright  2026 Hyperstack Inc.
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apierror'] = 'Hyperstack: {$a}';
$string['coursenav'] = 'Hyperstack நற்சான்றுகள்';
$string['error:groups'] = 'Hyperstack-இலிருந்து நற்சான்றுக் குழுக்களை ஏற்ற முடியவில்லை: {$a}';
$string['error:invalidkey'] = 'Hyperstack இந்த API கீயை ஏற்கவில்லை. செருகுநிரல் அமைப்புகளில் கீயைச் சரிபாருங்கள்.';
$string['error:lowbalance'] = 'Hyperstack கணக்கில் கிரெடிட்கள் எதுவும் மீதம் இல்லை. Moodle பின்னர் மீண்டும் முயலும்.';
$string['error:network'] = 'Hyperstack-ஐ அணுக முடியவில்லை. Moodle பின்னர் மீண்டும் முயலும்.';
$string['error:notconfigured'] = 'Hyperstack API கீ எதுவும் சேமிக்கப்படவில்லை. செருகுநிரல் அமைப்புகளில் ஒன்றைச் சேருங்கள்.';
$string['error:notconnected'] = 'இந்தத் தளம் இன்னும் Hyperstack-உடன் இணைக்கப்படவில்லை. தள நிர்வாகி API கீயைச் சேர்க்க வேண்டும்.';
$string['error:server'] = 'Hyperstack ஒரு பிழையுடன் பதிலளித்தது (HTTP {$a}).';
$string['error:unreadablekey'] = 'சேமித்த API கீயைப் படிக்க முடியவில்லை: தளத்தின் குறியாக்கக் கீ மாறியுள்ளது, அல்லது வலைச் சேவையகத்தால் அதைப் படிக்க முடியவில்லை. செருகுநிரல் அமைப்புகளில் API கீயை மீண்டும் உள்ளிடுங்கள்.';
$string['exists'] = 'இந்தக் கற்பவரிடம் Hyperstack-இல் இந்தக் குழுவின் நற்சான்று ஏற்கனவே உள்ளது, எனவே புதியது அனுப்பப்படவில்லை.';
$string['hyperstack:manage'] = 'ஒரு பாடநெறியில் Hyperstack நற்சான்றுகளை நிர்வகித்தல்';
$string['mapping:gone'] = '{$a} (இப்போது Hyperstack-இல் இல்லை)';
$string['mapping:groups'] = 'நற்சான்றுக் குழுக்கள்';
$string['mapping:help'] = 'கற்பவர் இந்தப் பாடநெறியை நிறைவுசெய்யும்போது, நீங்கள் தேர்ந்தெடுக்கும் ஒவ்வொரு குழுவிலிருந்தும் Hyperstack ஒரு நற்சான்றை வழங்கி, அதைக் கற்பவருக்கு மின்னஞ்சலில் அனுப்பும்.';
$string['mapping:nogroups'] = 'Hyperstack கணக்கில் நற்சான்றுக் குழுக்கள் எதுவும் இல்லை. முதலில் Hyperstack-இல் ஒன்றை உருவாக்குங்கள்.';
$string['mapping:saved'] = 'நற்சான்றுக் குழுக்கள் சேமிக்கப்பட்டன.';
$string['past:button'] = 'முன்பு நிறைவுசெய்தவர்களுக்கு வழங்கு';
$string['past:help'] = 'இந்தப் பாடநெறியை முன்பே நிறைவுசெய்த கற்பவர்கள்: {$a}. இந்தப் பாடநெறி வழியாக இந்தக் குழுக்களின் நற்சான்றை ஏற்கனவே பெற்ற கற்பவர்களுக்கு மற்றொன்று அனுப்பப்படாது.';
$string['past:queued'] = 'வரிசையில் சேர்க்கப்பட்ட நற்சான்றுகள்: {$a}. அடுத்த சில நிமிடங்களில் அவை அனுப்பப்படும்.';
$string['past:title'] = 'முன்பு நிறைவுசெய்த கற்பவர்கள்';
$string['pluginname'] = 'Hyperstack Credentials';
$string['privacy:metadata:hyperstack'] = 'நற்சான்றை வழங்க, கற்பவரின் விவரங்கள் Hyperstack-க்கு அனுப்பப்படுகின்றன. Hyperstack நற்சான்றை உருவாக்கி, அதைக் கற்பவருக்கு மின்னஞ்சலில் அனுப்புகிறது.';
$string['privacy:metadata:hyperstack:email'] = 'கற்பவரின் மின்னஞ்சல் முகவரி. நற்சான்று இதற்கு அனுப்பப்படும்.';
$string['privacy:metadata:hyperstack:fullname'] = 'கற்பவரின் முழுப் பெயர். இது நற்சான்றில் காட்டப்படும்.';
$string['privacy:metadata:issue'] = 'ஒவ்வொரு பாடநெறிக்கும் ஒவ்வொரு கற்பவருக்கும் வழங்கப்பட்ட நற்சான்றுகள், மற்றும் வழங்கல் எவ்வாறு நடந்தது.';
$string['privacy:metadata:issue:courseid'] = 'கற்பவர் நிறைவுசெய்த பாடநெறி.';
$string['privacy:metadata:issue:credentialurl'] = 'வழங்கப்பட்ட நற்சான்றின் முகவரி.';
$string['privacy:metadata:issue:grouptitle'] = 'Hyperstack நற்சான்றுக் குழு.';
$string['privacy:metadata:issue:message'] = 'நற்சான்று வழங்கப்படவில்லை என்றால், அதற்கான காரணம்.';
$string['privacy:metadata:issue:status'] = 'நற்சான்று வழங்கப்பட்டதா இல்லையா.';
$string['privacy:metadata:issue:timecreated'] = 'நற்சான்று வரிசையில் சேர்க்கப்பட்ட நேரம்.';
$string['privacy:metadata:issue:timemodified'] = 'நிலை கடைசியாக மாறிய நேரம்.';
$string['privacy:metadata:issue:userid'] = 'கற்பவர்.';
$string['privacy:path'] = 'Hyperstack நற்சான்றுகள்';
$string['report:back'] = 'நற்சான்றுக் குழுக்களுக்குத் திரும்பு';
$string['report:details'] = 'விவரங்கள்';
$string['report:empty'] = 'இன்னும் நற்சான்றுகள் இல்லை. கற்பவர்கள் பாடநெறியை நிறைவுசெய்யும்போது அவை இங்கே தோன்றும்.';
$string['report:group'] = 'நற்சான்றுக் குழு';
$string['report:learner'] = 'கற்பவர்';
$string['report:open'] = 'நற்சான்று பெற்றவர்களைப் பார்';
$string['report:retried'] = 'மீண்டும் வரிசையில் சேர்க்கப்பட்டது.';
$string['report:retry'] = 'மீண்டும் முயல்';
$string['report:status'] = 'நிலை';
$string['report:title'] = 'வழங்கப்பட்ட நற்சான்றுகள்';
$string['report:updated'] = 'புதுப்பிக்கப்பட்டது';
$string['report:view'] = 'நற்சான்றைப் பார்';
$string['settings:apikey'] = 'API கீ';
$string['settings:apikey_desc'] = 'Hyperstack-இல் அமைப்புகள் → டெவலப்பர்கள் என்பதைத் திறந்து ஒரு API கீயை உருவாக்குங்கள். அது குறியாக்கம் செய்யப்பட்டுச் சேமிக்கப்படும்.';
$string['settings:apiurl'] = 'API முகவரி';
$string['settings:apiurl_desc'] = 'Hyperstack ஆதரவுக் குழு மாற்றச் சொன்னால் மட்டுமே இதை மாற்றுங்கள்.';
$string['settings:intro'] = 'கற்பவர்கள் ஒரு பாடநெறியை நிறைவுசெய்யும்போது Hyperstack சான்றிதழ்களையும் பேட்ஜ்களையும் வழங்குங்கள். ஒரு Hyperstack கணக்கு தேவை; அதன் இலவசத் திட்டத்தில் 20 பெறுநர்கள் வரை அடங்குவர். API கீயைச் சேமித்த பிறகு, <a href="{$a}">இணைப்பைச் சோதியுங்கள்</a>. பின்னர் ஆசிரியர்கள் ஒவ்வொரு பாடநெறியிலும் மேலும் → Hyperstack நற்சான்றுகள் என்பதன் கீழ் நற்சான்றுக் குழுக்களைத் தேர்ந்தெடுப்பார்கள். பாடநெறி நிறைவு cron மூலம் கணக்கிடப்படுகிறது, எனவே cron இயங்க வேண்டும்.';
$string['settings:open'] = 'செருகுநிரல் அமைப்புகளைத் திறக்கவும்.';
$string['skip:unmapped'] = 'இந்தப் பாடநெறிக்கு இந்த நற்சான்றுக் குழு இப்போது தேர்ந்தெடுக்கப்படவில்லை.';
$string['skip:userdeleted'] = 'கற்பவரின் கணக்கு நீக்கப்பட்டது.';
$string['skip:usersuspended'] = 'கற்பவரின் கணக்கு இடைநிறுத்தப்பட்டுள்ளது.';
$string['status:exists'] = 'ஏற்கனவே இருந்தது';
$string['status:failed'] = 'தோல்வி';
$string['status:issued'] = 'வழங்கப்பட்டது';
$string['status:queued'] = 'வரிசையில்';
$string['status:retrying'] = 'மீண்டும் முயல்கிறது';
$string['status:skipped'] = 'தவிர்க்கப்பட்டது';
$string['task:issue'] = 'Hyperstack நற்சான்றை வழங்குதல்';
$string['test:failed'] = 'இணைப்பு தோல்வியடைந்தது. {$a}';
$string['test:ok'] = '"{$a->name}" என்ற Hyperstack கணக்குடன் இணைக்கப்பட்டது. மீதமுள்ள கிரெடிட்கள்: {$a->credits}.';
$string['test:title'] = 'Hyperstack இணைப்பைச் சோதி';
$string['warn:completiondisabled'] = 'இந்தப் பாடநெறிக்கு நிறைவு கண்காணிப்பு முடக்கப்பட்டுள்ளது, எனவே நற்சான்றுகள் வழங்கப்படாது. பாடநெறி அமைப்புகளில் அதை இயக்குங்கள்.';
$string['warn:nocriteria'] = 'இந்தப் பாடநெறிக்கு நிறைவு நிபந்தனைகள் இல்லை, எனவே நற்சான்றுகள் வழங்கப்படாது. <a href="{$a}">பாடநெறி நிறைவு நிபந்தனைகளை அமையுங்கள்</a>.';
