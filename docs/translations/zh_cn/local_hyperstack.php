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
 * Simplified Chinese strings.
 *
 * @package    local_hyperstack
 * @copyright  2026 Hyperstack Inc.
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apierror'] = 'Hyperstack：{$a}';
$string['coursenav'] = 'Hyperstack 凭证';
$string['error:groups'] = '无法从 Hyperstack 加载凭证组：{$a}';
$string['error:invalidkey'] = 'Hyperstack 未接受该 API 密钥。请在插件设置中检查密钥。';
$string['error:lowbalance'] = 'Hyperstack 账户已没有剩余点数。Moodle 稍后会重试。';
$string['error:network'] = '无法连接到 Hyperstack。Moodle 稍后会重试。';
$string['error:notconfigured'] = '尚未保存 Hyperstack API 密钥。请在插件设置中添加。';
$string['error:notconnected'] = '此网站尚未连接到 Hyperstack。网站管理员必须添加 API 密钥。';
$string['error:server'] = 'Hyperstack 返回了错误（HTTP {$a}）。';
$string['error:unreadablekey'] = '无法读取已保存的 API 密钥：网站的加密密钥已更改，或 Web 服务器无法读取该加密密钥。请在插件设置中重新输入 API 密钥。';
$string['exists'] = '该学员在 Hyperstack 中已有此凭证组的凭证，因此未发送新凭证。';
$string['hyperstack:manage'] = '管理课程中的 Hyperstack 凭证';
$string['mapping:gone'] = '{$a}（已不在 Hyperstack 中）';
$string['mapping:groups'] = '凭证组';
$string['mapping:help'] = '学员完成本课程后，Hyperstack 会从您选择的每个凭证组颁发一份凭证，并通过电子邮件发送给学员。';
$string['mapping:nogroups'] = 'Hyperstack 账户中没有凭证组。请先在 Hyperstack 中创建一个。';
$string['mapping:saved'] = '凭证组已保存。';
$string['past:button'] = '向以往完成者颁发';
$string['past:help'] = '此前已完成本课程的学员：{$a}。已通过本课程获得这些凭证组凭证的学员不会再次收到。';
$string['past:queued'] = '已加入队列的凭证：{$a}。将在几分钟内发送。';
$string['past:title'] = '较早完成的学员';
$string['pluginname'] = 'Hyperstack Credentials';
$string['privacy:metadata:hyperstack'] = '为了颁发凭证，学员的信息会发送到 Hyperstack，由 Hyperstack 创建凭证并通过电子邮件发送给学员。';
$string['privacy:metadata:hyperstack:email'] = '学员的电子邮箱地址，凭证将发送到此地址。';
$string['privacy:metadata:hyperstack:fullname'] = '学员的全名，显示在凭证上。';
$string['privacy:metadata:issue'] = '每门课程中颁发给每位学员的凭证，以及颁发结果。';
$string['privacy:metadata:issue:courseid'] = '学员完成的课程。';
$string['privacy:metadata:issue:credentialurl'] = '已颁发凭证的地址。';
$string['privacy:metadata:issue:grouptitle'] = 'Hyperstack 凭证组。';
$string['privacy:metadata:issue:message'] = '凭证未颁发时的原因。';
$string['privacy:metadata:issue:status'] = '凭证是否已颁发。';
$string['privacy:metadata:issue:timecreated'] = '凭证加入队列的时间。';
$string['privacy:metadata:issue:timemodified'] = '状态最后一次更改的时间。';
$string['privacy:metadata:issue:userid'] = '学员。';
$string['privacy:path'] = 'Hyperstack 凭证';
$string['report:back'] = '返回凭证组';
$string['report:details'] = '详细信息';
$string['report:empty'] = '暂无凭证。学员完成课程后，凭证会显示在这里。';
$string['report:group'] = '凭证组';
$string['report:learner'] = '学员';
$string['report:open'] = '查看谁已获得凭证';
$string['report:retried'] = '已重新加入队列。';
$string['report:retry'] = '重试';
$string['report:status'] = '状态';
$string['report:title'] = '已颁发的凭证';
$string['report:updated'] = '更新时间';
$string['report:view'] = '查看凭证';
$string['settings:apikey'] = 'API 密钥';
$string['settings:apikey_desc'] = '在 Hyperstack 中打开“设置 → 开发者”，然后创建 API 密钥。密钥以加密方式存储。';
$string['settings:apiurl'] = 'API 地址';
$string['settings:apiurl_desc'] = '除非 Hyperstack 支持团队要求您更改，否则请保持不变。';
$string['settings:intro'] = '在学员完成课程时颁发 Hyperstack 证书和徽章。需要 Hyperstack 账户；免费套餐最多支持 20 位获得者。保存 API 密钥后，请<a href="{$a}">测试连接</a>。之后，教师可在每门课程的“更多 → Hyperstack 凭证”中选择凭证组。课程完成情况由 cron 计算，因此 cron 必须运行。';
$string['settings:open'] = '打开插件设置。';
$string['skip:unmapped'] = '此课程已不再选择该凭证组。';
$string['skip:userdeleted'] = '该学员的账户已被删除。';
$string['skip:usersuspended'] = '该学员的账户已被暂停。';
$string['status:exists'] = '已拥有';
$string['status:failed'] = '失败';
$string['status:issued'] = '已颁发';
$string['status:queued'] = '排队中';
$string['status:retrying'] = '正在重试';
$string['status:skipped'] = '已跳过';
$string['task:issue'] = '颁发 Hyperstack 凭证';
$string['test:failed'] = '连接失败。{$a}';
$string['test:ok'] = '已连接到 Hyperstack 账户“{$a->name}”。剩余点数：{$a->credits}。';
$string['test:title'] = '测试 Hyperstack 连接';
$string['warn:completiondisabled'] = '此课程未启用进度跟踪，因此不会颁发凭证。请在课程设置中启用。';
$string['warn:nocriteria'] = '此课程没有设置完成条件，因此不会颁发凭证。<a href="{$a}">设置课程完成条件</a>。';
