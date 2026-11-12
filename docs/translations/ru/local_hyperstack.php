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
 * Russian strings.
 *
 * @package    local_hyperstack
 * @copyright  2026 Hyperstack Inc.
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apierror'] = 'Hyperstack: {$a}';
$string['coursenav'] = 'Документы Hyperstack';
$string['error:groups'] = 'Не удалось загрузить группы документов из Hyperstack: {$a}';
$string['error:invalidkey'] = 'Hyperstack не принял API-ключ. Проверьте ключ в настройках плагина.';
$string['error:lowbalance'] = 'В аккаунте Hyperstack не осталось кредитов. Moodle повторит попытку позже.';
$string['error:network'] = 'Не удалось подключиться к Hyperstack. Moodle повторит попытку позже.';
$string['error:notconfigured'] = 'API-ключ Hyperstack не сохранён. Добавьте его в настройках плагина.';
$string['error:notconnected'] = 'Этот сайт ещё не подключён к Hyperstack. Администратор сайта должен добавить API-ключ.';
$string['error:server'] = 'Hyperstack вернул ошибку (HTTP {$a}).';
$string['error:unreadablekey'] = 'Не удаётся прочитать сохранённый API-ключ: ключ шифрования сайта изменился или веб-сервер не может его прочитать. Введите API-ключ ещё раз в настройках плагина.';
$string['exists'] = 'У учащегося уже есть документ из этой группы в Hyperstack, поэтому новый не отправлен.';
$string['hyperstack:manage'] = 'Управление документами Hyperstack в курсе';
$string['mapping:gone'] = '{$a} (больше нет в Hyperstack)';
$string['mapping:groups'] = 'Группы документов';
$string['mapping:help'] = 'Когда учащийся завершает этот курс, Hyperstack выдаёт документ из каждой выбранной вами группы и отправляет его учащемуся по электронной почте.';
$string['mapping:nogroups'] = 'В аккаунте Hyperstack нет групп документов. Сначала создайте группу в Hyperstack.';
$string['mapping:saved'] = 'Группы документов сохранены.';
$string['past:button'] = 'Выдать тем, кто уже завершил курс';
$string['past:help'] = 'Учащиеся, которые уже завершили этот курс: {$a}. Учащимся, у которых уже есть документ из этих групп по этому курсу, повторный документ не отправляется.';
$string['past:queued'] = 'Документы в очереди: {$a}. Они будут отправлены в ближайшие минуты.';
$string['past:title'] = 'Учащиеся, завершившие курс ранее';
$string['pluginname'] = 'Hyperstack Credentials';
$string['privacy:metadata:hyperstack'] = 'Чтобы выдать документ, данные учащегося отправляются в Hyperstack, который создаёт документ и отправляет его учащемуся по электронной почте.';
$string['privacy:metadata:hyperstack:email'] = 'Адрес электронной почты учащегося, на который отправляется документ.';
$string['privacy:metadata:hyperstack:fullname'] = 'Полное имя учащегося, которое указывается в документе.';
$string['privacy:metadata:issue'] = 'Документы, выданные каждому учащемуся по каждому курсу, и результат выдачи.';
$string['privacy:metadata:issue:courseid'] = 'Курс, который завершил учащийся.';
$string['privacy:metadata:issue:credentialurl'] = 'Адрес выданного документа.';
$string['privacy:metadata:issue:grouptitle'] = 'Группа документов Hyperstack.';
$string['privacy:metadata:issue:message'] = 'Причина, по которой документ не был выдан, если он не был выдан.';
$string['privacy:metadata:issue:status'] = 'Был ли выдан документ.';
$string['privacy:metadata:issue:timecreated'] = 'Когда документ был поставлен в очередь.';
$string['privacy:metadata:issue:timemodified'] = 'Когда статус изменился в последний раз.';
$string['privacy:metadata:issue:userid'] = 'Учащийся.';
$string['privacy:path'] = 'Документы Hyperstack';
$string['report:back'] = 'Назад к группам документов';
$string['report:details'] = 'Подробности';
$string['report:empty'] = 'Документов пока нет. Они появятся здесь, когда учащиеся завершат курс.';
$string['report:group'] = 'Группа документов';
$string['report:learner'] = 'Учащийся';
$string['report:open'] = 'Посмотреть, кто получил документ';
$string['report:retried'] = 'Снова поставлено в очередь.';
$string['report:retry'] = 'Повторить';
$string['report:status'] = 'Статус';
$string['report:title'] = 'Выданные документы';
$string['report:updated'] = 'Обновлено';
$string['report:view'] = 'Открыть документ';
$string['settings:apikey'] = 'API-ключ';
$string['settings:apikey_desc'] = 'В Hyperstack откройте Настройки → Разработчикам и создайте API-ключ. Он хранится в зашифрованном виде.';
$string['settings:apiurl'] = 'Адрес API';
$string['settings:apiurl_desc'] = 'Не меняйте это значение, если об этом не попросит служба поддержки Hyperstack.';
$string['settings:intro'] = 'Выдавайте сертификаты и бейджи Hyperstack, когда учащиеся завершают курс. Нужен аккаунт Hyperstack; бесплатный тариф рассчитан на 20 получателей. После сохранения API-ключа <a href="{$a}">проверьте подключение</a>. Затем преподаватели выбирают группы документов в каждом курсе в разделе Ещё → Документы Hyperstack. Завершение курса рассчитывается через cron, поэтому cron должен быть запущен.';
$string['settings:open'] = 'Открыть настройки плагина.';
$string['skip:unmapped'] = 'Группа документов больше не выбрана для этого курса.';
$string['skip:userdeleted'] = 'Учётная запись учащегося удалена.';
$string['skip:usersuspended'] = 'Учётная запись учащегося заблокирована.';
$string['status:exists'] = 'Уже был выдан';
$string['status:failed'] = 'Ошибка';
$string['status:issued'] = 'Выдано';
$string['status:queued'] = 'В очереди';
$string['status:retrying'] = 'Повторная попытка';
$string['status:skipped'] = 'Пропущено';
$string['task:issue'] = 'Выдача документа Hyperstack';
$string['test:failed'] = 'Не удалось подключиться. {$a}';
$string['test:ok'] = 'Подключено к аккаунту Hyperstack «{$a->name}». Осталось кредитов: {$a->credits}.';
$string['test:title'] = 'Проверка подключения к Hyperstack';
$string['warn:completiondisabled'] = 'В этом курсе выключено отслеживание выполнения, поэтому документы не выдаются. Включите его в настройках курса.';
$string['warn:nocriteria'] = 'В этом курсе нет условий завершения, поэтому документы не выдаются. <a href="{$a}">Задайте условия завершения курса</a>.';
