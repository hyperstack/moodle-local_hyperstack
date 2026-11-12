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
 * Italian strings.
 *
 * @package    local_hyperstack
 * @copyright  2026 Hyperstack Inc.
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apierror'] = 'Hyperstack: {$a}';
$string['coursenav'] = 'Credenziali Hyperstack';
$string['error:groups'] = 'Impossibile caricare i gruppi di credenziali da Hyperstack: {$a}';
$string['error:invalidkey'] = 'Hyperstack non ha accettato la chiave API. Controlla la chiave nelle impostazioni del plugin.';
$string['error:lowbalance'] = 'L\'account Hyperstack non ha più crediti. Moodle riproverà più tardi.';
$string['error:network'] = 'Impossibile raggiungere Hyperstack. Moodle riproverà più tardi.';
$string['error:notconfigured'] = 'Nessuna chiave API di Hyperstack salvata. Aggiungine una nelle impostazioni del plugin.';
$string['error:notconnected'] = 'Questo sito non è ancora collegato a Hyperstack. Un amministratore del sito deve aggiungere la chiave API.';
$string['error:server'] = 'Hyperstack ha risposto con un errore (HTTP {$a}).';
$string['error:unreadablekey'] = 'Impossibile leggere la chiave API salvata: la chiave di crittografia del sito è cambiata o il server web non riesce a leggerla. Inserisci di nuovo la chiave API nelle impostazioni del plugin.';
$string['exists'] = 'Lo studente ha già una credenziale di questo gruppo in Hyperstack, quindi non ne è stata inviata una nuova.';
$string['hyperstack:manage'] = 'Gestire le credenziali Hyperstack in un corso';
$string['mapping:gone'] = '{$a} (non più presente in Hyperstack)';
$string['mapping:groups'] = 'Gruppi di credenziali';
$string['mapping:help'] = 'Quando uno studente completa questo corso, Hyperstack emette una credenziale da ogni gruppo selezionato e la invia per email allo studente.';
$string['mapping:nogroups'] = 'L\'account Hyperstack non ha gruppi di credenziali. Creane prima uno in Hyperstack.';
$string['mapping:saved'] = 'Gruppi di credenziali salvati.';
$string['past:button'] = 'Emetti a chi ha già completato il corso';
$string['past:help'] = 'Studenti che hanno completato questo corso in precedenza: {$a}. Agli studenti che hanno già una credenziale di questi gruppi tramite questo corso non ne viene inviata un\'altra.';
$string['past:queued'] = 'Credenziali in coda: {$a}. Verranno inviate nei prossimi minuti.';
$string['past:title'] = 'Studenti che hanno completato in precedenza';
$string['pluginname'] = 'Hyperstack Credentials';
$string['privacy:metadata:hyperstack'] = 'Per emettere una credenziale, i dati dello studente vengono inviati a Hyperstack, che crea la credenziale e la invia per email allo studente.';
$string['privacy:metadata:hyperstack:email'] = 'L\'indirizzo email dello studente, a cui viene inviata la credenziale.';
$string['privacy:metadata:hyperstack:fullname'] = 'Il nome completo dello studente, mostrato sulla credenziale.';
$string['privacy:metadata:issue'] = 'Le credenziali emesse a ogni studente per ogni corso e l\'esito dell\'emissione.';
$string['privacy:metadata:issue:courseid'] = 'Il corso completato dallo studente.';
$string['privacy:metadata:issue:credentialurl'] = 'L\'indirizzo della credenziale emessa.';
$string['privacy:metadata:issue:grouptitle'] = 'Il gruppo di credenziali Hyperstack.';
$string['privacy:metadata:issue:message'] = 'Il motivo per cui la credenziale non è stata emessa, se non è stata emessa.';
$string['privacy:metadata:issue:status'] = 'Se la credenziale è stata emessa.';
$string['privacy:metadata:issue:timecreated'] = 'Quando la credenziale è stata messa in coda.';
$string['privacy:metadata:issue:timemodified'] = 'Quando lo stato è cambiato l\'ultima volta.';
$string['privacy:metadata:issue:userid'] = 'Lo studente.';
$string['privacy:path'] = 'Credenziali Hyperstack';
$string['report:back'] = 'Torna ai gruppi di credenziali';
$string['report:details'] = 'Dettagli';
$string['report:empty'] = 'Ancora nessuna credenziale. Compaiono qui quando gli studenti completano il corso.';
$string['report:group'] = 'Gruppo di credenziali';
$string['report:learner'] = 'Studente';
$string['report:open'] = 'Vedi chi ha ricevuto una credenziale';
$string['report:retried'] = 'Rimessa in coda.';
$string['report:retry'] = 'Riprova';
$string['report:status'] = 'Stato';
$string['report:title'] = 'Credenziali emesse';
$string['report:updated'] = 'Aggiornato';
$string['report:view'] = 'Visualizza credenziale';
$string['settings:apikey'] = 'Chiave API';
$string['settings:apikey_desc'] = 'In Hyperstack, apri Impostazioni → Sviluppatori e crea una chiave API. Viene salvata in forma crittografata.';
$string['settings:apiurl'] = 'Indirizzo API';
$string['settings:apiurl_desc'] = 'Lascia questo valore invariato, a meno che l\'assistenza Hyperstack non ti chieda di cambiarlo.';
$string['settings:intro'] = 'Emetti certificati e badge Hyperstack quando gli studenti completano un corso. È necessario un account Hyperstack; il piano gratuito copre fino a 20 destinatari. Dopo aver salvato la chiave API, <a href="{$a}">verifica la connessione</a>. I docenti scelgono poi i gruppi di credenziali in ogni corso, da Altro → Credenziali Hyperstack. Il completamento del corso viene calcolato dal cron, quindi il cron deve essere in esecuzione.';
$string['settings:open'] = 'Apri le impostazioni del plugin.';
$string['skip:unmapped'] = 'Il gruppo di credenziali non è più selezionato per questo corso.';
$string['skip:userdeleted'] = 'L\'account dello studente è stato eliminato.';
$string['skip:usersuspended'] = 'L\'account dello studente è sospeso.';
$string['status:exists'] = 'Già presente';
$string['status:failed'] = 'Non riuscita';
$string['status:issued'] = 'Emessa';
$string['status:queued'] = 'In coda';
$string['status:retrying'] = 'Nuovo tentativo';
$string['status:skipped'] = 'Saltata';
$string['task:issue'] = 'Emettere una credenziale Hyperstack';
$string['test:failed'] = 'Connessione non riuscita. {$a}';
$string['test:ok'] = 'Connesso all\'account Hyperstack "{$a->name}". Crediti rimasti: {$a->credits}.';
$string['test:title'] = 'Verifica la connessione a Hyperstack';
$string['warn:completiondisabled'] = 'Il tracciamento del completamento è disattivato per questo corso, quindi non vengono emesse credenziali. Attivalo nelle impostazioni del corso.';
$string['warn:nocriteria'] = 'Questo corso non ha condizioni di completamento, quindi non vengono emesse credenziali. <a href="{$a}">Imposta le condizioni di completamento del corso</a>.';
