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
 * Korean strings.
 *
 * @package    local_hyperstack
 * @copyright  2026 Hyperstack Inc.
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apierror'] = 'Hyperstack: {$a}';
$string['coursenav'] = 'Hyperstack 자격 증명';
$string['error:groups'] = 'Hyperstack에서 자격 증명 그룹을 불러올 수 없습니다: {$a}';
$string['error:invalidkey'] = 'Hyperstack에서 API 키를 허용하지 않았습니다. 플러그인 설정에서 키를 확인하십시오.';
$string['error:lowbalance'] = 'Hyperstack 계정에 남은 크레딧이 없습니다. Moodle이 나중에 다시 시도합니다.';
$string['error:network'] = 'Hyperstack에 연결할 수 없습니다. Moodle이 나중에 다시 시도합니다.';
$string['error:notconfigured'] = '저장된 Hyperstack API 키가 없습니다. 플러그인 설정에서 키를 추가하십시오.';
$string['error:notconnected'] = '이 사이트는 아직 Hyperstack에 연결되지 않았습니다. 사이트 관리자가 API 키를 추가해야 합니다.';
$string['error:server'] = 'Hyperstack에서 오류를 반환했습니다(HTTP {$a}).';
$string['error:unreadablekey'] = '저장된 API 키를 읽을 수 없습니다. 사이트의 암호화 키가 변경되었거나 웹 서버가 암호화 키를 읽을 수 없습니다. 플러그인 설정에서 API 키를 다시 입력하십시오.';
$string['exists'] = '이 학습자는 Hyperstack에 이 그룹의 자격 증명이 이미 있으므로 새 자격 증명을 보내지 않았습니다.';
$string['hyperstack:manage'] = '강좌에서 Hyperstack 자격 증명 관리';
$string['mapping:gone'] = '{$a}(Hyperstack에 더 이상 없음)';
$string['mapping:groups'] = '자격 증명 그룹';
$string['mapping:help'] = '학습자가 이 강좌를 이수하면 Hyperstack이 선택한 각 그룹의 자격 증명을 발급하고 학습자에게 이메일로 보냅니다.';
$string['mapping:nogroups'] = 'Hyperstack 계정에 자격 증명 그룹이 없습니다. 먼저 Hyperstack에서 그룹을 만드십시오.';
$string['mapping:saved'] = '자격 증명 그룹을 저장했습니다.';
$string['past:button'] = '이전 이수자에게 발급';
$string['past:help'] = '이전에 이 강좌를 이수한 학습자: {$a}. 이 강좌를 통해 이 그룹의 자격 증명을 이미 받은 학습자에게는 다시 보내지 않습니다.';
$string['past:queued'] = '대기열에 추가된 자격 증명: {$a}. 몇 분 안에 발송됩니다.';
$string['past:title'] = '이전에 이수한 학습자';
$string['pluginname'] = 'Hyperstack Credentials';
$string['privacy:metadata:hyperstack'] = '자격 증명을 발급하기 위해 학습자의 정보를 Hyperstack에 보냅니다. Hyperstack은 자격 증명을 만들어 학습자에게 이메일로 보냅니다.';
$string['privacy:metadata:hyperstack:email'] = '자격 증명을 받을 학습자의 이메일 주소입니다.';
$string['privacy:metadata:hyperstack:fullname'] = '자격 증명에 표시되는 학습자의 전체 이름입니다.';
$string['privacy:metadata:issue'] = '강좌별로 각 학습자에게 발급된 자격 증명과 발급 결과입니다.';
$string['privacy:metadata:issue:courseid'] = '학습자가 이수한 강좌입니다.';
$string['privacy:metadata:issue:credentialurl'] = '발급된 자격 증명의 주소입니다.';
$string['privacy:metadata:issue:grouptitle'] = 'Hyperstack 자격 증명 그룹입니다.';
$string['privacy:metadata:issue:message'] = '자격 증명이 발급되지 않은 경우 그 이유입니다.';
$string['privacy:metadata:issue:status'] = '자격 증명의 발급 여부입니다.';
$string['privacy:metadata:issue:timecreated'] = '자격 증명이 대기열에 추가된 시간입니다.';
$string['privacy:metadata:issue:timemodified'] = '상태가 마지막으로 변경된 시간입니다.';
$string['privacy:metadata:issue:userid'] = '학습자입니다.';
$string['privacy:path'] = 'Hyperstack 자격 증명';
$string['report:back'] = '자격 증명 그룹으로 돌아가기';
$string['report:details'] = '세부 정보';
$string['report:empty'] = '아직 자격 증명이 없습니다. 학습자가 강좌를 이수하면 여기에 표시됩니다.';
$string['report:group'] = '자격 증명 그룹';
$string['report:learner'] = '학습자';
$string['report:open'] = '자격 증명을 받은 사람 보기';
$string['report:retried'] = '다시 대기열에 추가했습니다.';
$string['report:retry'] = '다시 시도';
$string['report:status'] = '상태';
$string['report:title'] = '발급된 자격 증명';
$string['report:updated'] = '업데이트됨';
$string['report:view'] = '자격 증명 보기';
$string['settings:apikey'] = 'API 키';
$string['settings:apikey_desc'] = 'Hyperstack에서 설정 → 개발자를 열고 API 키를 만드십시오. 키는 암호화되어 저장됩니다.';
$string['settings:apiurl'] = 'API 주소';
$string['settings:apiurl_desc'] = 'Hyperstack 지원팀에서 변경을 요청하지 않는 한 그대로 두십시오.';
$string['settings:intro'] = '학습자가 강좌를 이수하면 Hyperstack 인증서와 배지를 발급합니다. Hyperstack 계정이 필요하며, 무료 요금제로 수령인 최대 20명까지 발급할 수 있습니다. API 키를 저장한 후 <a href="{$a}">연결을 테스트하십시오</a>. 그런 다음 교수자가 각 강좌의 더 보기 → Hyperstack 자격 증명에서 자격 증명 그룹을 선택합니다. 강좌 이수는 cron으로 계산되므로 cron이 실행되어야 합니다.';
$string['settings:open'] = '플러그인 설정을 엽니다.';
$string['skip:unmapped'] = '이 강좌에서 해당 자격 증명 그룹이 더 이상 선택되어 있지 않습니다.';
$string['skip:userdeleted'] = '학습자의 계정이 삭제되었습니다.';
$string['skip:usersuspended'] = '학습자의 계정이 정지되었습니다.';
$string['status:exists'] = '이미 보유';
$string['status:failed'] = '실패';
$string['status:issued'] = '발급됨';
$string['status:queued'] = '대기 중';
$string['status:retrying'] = '재시도 중';
$string['status:skipped'] = '건너뜀';
$string['task:issue'] = 'Hyperstack 자격 증명 발급';
$string['test:failed'] = '연결에 실패했습니다. {$a}';
$string['test:ok'] = 'Hyperstack 계정 "{$a->name}"에 연결되었습니다. 남은 크레딧: {$a->credits}.';
$string['test:title'] = 'Hyperstack 연결 테스트';
$string['warn:completiondisabled'] = '이 강좌는 이수 추적이 꺼져 있어 자격 증명이 발급되지 않습니다. 강좌 설정에서 이수 추적을 켜십시오.';
$string['warn:nocriteria'] = '이 강좌에는 이수 조건이 없어 자격 증명이 발급되지 않습니다. <a href="{$a}">강좌 이수 조건을 설정하십시오</a>.';
