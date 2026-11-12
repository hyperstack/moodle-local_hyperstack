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
 * German strings.
 *
 * @package    local_hyperstack
 * @copyright  2026 Hyperstack Inc.
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apierror'] = 'Hyperstack: {$a}';
$string['coursenav'] = 'Hyperstack-Nachweise';
$string['error:groups'] = 'Die Nachweisgruppen konnten nicht von Hyperstack geladen werden: {$a}';
$string['error:invalidkey'] = 'Hyperstack hat den API-Schlüssel nicht akzeptiert. Prüfen Sie den Schlüssel in den Plugin-Einstellungen.';
$string['error:lowbalance'] = 'Das Hyperstack-Konto hat keine Credits mehr. Moodle versucht es später erneut.';
$string['error:network'] = 'Hyperstack ist nicht erreichbar. Moodle versucht es später erneut.';
$string['error:notconfigured'] = 'Es ist kein Hyperstack-API-Schlüssel gespeichert. Fügen Sie einen in den Plugin-Einstellungen hinzu.';
$string['error:notconnected'] = 'Diese Website ist noch nicht mit Hyperstack verbunden. Ein/e Administrator/in muss den API-Schlüssel hinzufügen.';
$string['error:server'] = 'Hyperstack hat mit einem Fehler geantwortet (HTTP {$a}).';
$string['error:unreadablekey'] = 'Der gespeicherte API-Schlüssel kann nicht gelesen werden: Der Verschlüsselungsschlüssel der Website hat sich geändert oder kann vom Webserver nicht gelesen werden. Geben Sie den API-Schlüssel in den Plugin-Einstellungen erneut ein.';
$string['exists'] = 'Die/der Lernende hat in Hyperstack bereits einen Nachweis aus dieser Gruppe, daher wurde kein neuer gesendet.';
$string['hyperstack:manage'] = 'Hyperstack-Nachweise in einem Kurs verwalten';
$string['mapping:gone'] = '{$a} (nicht mehr in Hyperstack)';
$string['mapping:groups'] = 'Nachweisgruppen';
$string['mapping:help'] = 'Wenn Lernende diesen Kurs abschließen, stellt Hyperstack aus jeder ausgewählten Gruppe einen Nachweis aus und sendet ihn per E-Mail an die Lernenden.';
$string['mapping:nogroups'] = 'Das Hyperstack-Konto hat keine Nachweisgruppen. Erstellen Sie zuerst eine in Hyperstack.';
$string['mapping:saved'] = 'Nachweisgruppen gespeichert.';
$string['past:button'] = 'An Lernende mit früherem Abschluss ausstellen';
$string['past:help'] = 'Lernende, die diesen Kurs bereits früher abgeschlossen haben: {$a}. Lernende, die über diesen Kurs bereits einen Nachweis aus diesen Gruppen haben, erhalten keinen weiteren.';
$string['past:queued'] = 'Nachweise in der Warteschlange: {$a}. Sie werden in den nächsten Minuten gesendet.';
$string['past:title'] = 'Lernende mit früherem Abschluss';
$string['pluginname'] = 'Hyperstack Credentials';
$string['privacy:metadata:hyperstack'] = 'Um einen Nachweis auszustellen, werden die Daten der Lernenden an Hyperstack gesendet. Hyperstack erstellt den Nachweis und sendet ihn per E-Mail an die Lernenden.';
$string['privacy:metadata:hyperstack:email'] = 'Die E-Mail-Adresse der Lernenden, an die der Nachweis gesendet wird.';
$string['privacy:metadata:hyperstack:fullname'] = 'Der vollständige Name der Lernenden, der auf dem Nachweis steht.';
$string['privacy:metadata:issue'] = 'Die Nachweise, die Lernenden für jeden Kurs ausgestellt wurden, und wie die Ausstellung verlief.';
$string['privacy:metadata:issue:courseid'] = 'Der Kurs, den die/der Lernende abgeschlossen hat.';
$string['privacy:metadata:issue:credentialurl'] = 'Die Adresse des ausgestellten Nachweises.';
$string['privacy:metadata:issue:grouptitle'] = 'Die Hyperstack-Nachweisgruppe.';
$string['privacy:metadata:issue:message'] = 'Warum der Nachweis nicht ausgestellt wurde, falls er nicht ausgestellt wurde.';
$string['privacy:metadata:issue:status'] = 'Ob der Nachweis ausgestellt wurde.';
$string['privacy:metadata:issue:timecreated'] = 'Wann der Nachweis in die Warteschlange gestellt wurde.';
$string['privacy:metadata:issue:timemodified'] = 'Wann sich der Status zuletzt geändert hat.';
$string['privacy:metadata:issue:userid'] = 'Die/der Lernende.';
$string['privacy:path'] = 'Hyperstack-Nachweise';
$string['report:back'] = 'Zurück zu den Nachweisgruppen';
$string['report:details'] = 'Details';
$string['report:empty'] = 'Noch keine Nachweise. Sie erscheinen hier, wenn Lernende den Kurs abschließen.';
$string['report:group'] = 'Nachweisgruppe';
$string['report:learner'] = 'Lernende/r';
$string['report:open'] = 'Sehen, wer einen Nachweis erhalten hat';
$string['report:retried'] = 'Erneut in die Warteschlange gestellt.';
$string['report:retry'] = 'Erneut versuchen';
$string['report:status'] = 'Status';
$string['report:title'] = 'Ausgestellte Nachweise';
$string['report:updated'] = 'Aktualisiert';
$string['report:view'] = 'Nachweis ansehen';
$string['settings:apikey'] = 'API-Schlüssel';
$string['settings:apikey_desc'] = 'Öffnen Sie in Hyperstack Einstellungen → Entwickler und erstellen Sie einen API-Schlüssel. Er wird verschlüsselt gespeichert.';
$string['settings:apiurl'] = 'API-Adresse';
$string['settings:apiurl_desc'] = 'Lassen Sie diesen Wert unverändert, es sei denn, der Hyperstack-Support bittet Sie, ihn zu ändern.';
$string['settings:intro'] = 'Stellen Sie Hyperstack-Zertifikate und -Badges aus, wenn Lernende einen Kurs abschließen. Ein Hyperstack-Konto ist erforderlich; der kostenlose Tarif umfasst bis zu 20 Empfänger. Nachdem Sie den API-Schlüssel gespeichert haben, <a href="{$a}">testen Sie die Verbindung</a>. Trainer/innen wählen dann in jedem Kurs unter Mehr → Hyperstack-Nachweise die Nachweisgruppen aus. Der Kursabschluss wird per cron berechnet, daher muss cron laufen.';
$string['settings:open'] = 'Plugin-Einstellungen öffnen.';
$string['skip:unmapped'] = 'Die Nachweisgruppe ist für diesen Kurs nicht mehr ausgewählt.';
$string['skip:userdeleted'] = 'Das Konto der/des Lernenden wurde gelöscht.';
$string['skip:usersuspended'] = 'Das Konto der/des Lernenden ist gesperrt.';
$string['status:exists'] = 'Bereits vorhanden';
$string['status:failed'] = 'Fehlgeschlagen';
$string['status:issued'] = 'Ausgestellt';
$string['status:queued'] = 'In Warteschlange';
$string['status:retrying'] = 'Wird erneut versucht';
$string['status:skipped'] = 'Übersprungen';
$string['task:issue'] = 'Einen Hyperstack-Nachweis ausstellen';
$string['test:failed'] = 'Die Verbindung ist fehlgeschlagen. {$a}';
$string['test:ok'] = 'Verbunden mit dem Hyperstack-Konto „{$a->name}“. Verbleibende Credits: {$a->credits}.';
$string['test:title'] = 'Hyperstack-Verbindung testen';
$string['warn:completiondisabled'] = 'Die Abschlussverfolgung ist für diesen Kurs deaktiviert, daher werden keine Nachweise ausgestellt. Aktivieren Sie sie in den Kurseinstellungen.';
$string['warn:nocriteria'] = 'Dieser Kurs hat keine Abschlussbedingungen, daher werden keine Nachweise ausgestellt. <a href="{$a}">Bedingungen für den Kursabschluss festlegen</a>.';
