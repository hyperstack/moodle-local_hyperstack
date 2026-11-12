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
 * French strings.
 *
 * @package    local_hyperstack
 * @copyright  2026 Hyperstack Inc.
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apierror'] = 'Hyperstack : {$a}';
$string['coursenav'] = 'Certifications Hyperstack';
$string['error:groups'] = 'Impossible de charger les groupes de certifications depuis Hyperstack : {$a}';
$string['error:invalidkey'] = 'Hyperstack n\'a pas accepté la clé API. Vérifiez la clé dans les paramètres du plugin.';
$string['error:lowbalance'] = 'Le compte Hyperstack n\'a plus de crédits. Moodle réessaiera plus tard.';
$string['error:network'] = 'Impossible de joindre Hyperstack. Moodle réessaiera plus tard.';
$string['error:notconfigured'] = 'Aucune clé API Hyperstack n\'est enregistrée. Ajoutez-en une dans les paramètres du plugin.';
$string['error:notconnected'] = 'Ce site n\'est pas encore connecté à Hyperstack. Un administrateur du site doit ajouter la clé API.';
$string['error:server'] = 'Hyperstack a répondu par une erreur (HTTP {$a}).';
$string['error:unreadablekey'] = 'La clé API enregistrée ne peut pas être lue : la clé de chiffrement du site a changé ou le serveur web ne peut pas la lire. Saisissez à nouveau la clé API dans les paramètres du plugin.';
$string['exists'] = 'L\'apprenant a déjà une certification de ce groupe dans Hyperstack, aucune nouvelle n\'a donc été envoyée.';
$string['hyperstack:manage'] = 'Gérer les certifications Hyperstack dans un cours';
$string['mapping:gone'] = '{$a} (n\'est plus dans Hyperstack)';
$string['mapping:groups'] = 'Groupes de certifications';
$string['mapping:help'] = 'Lorsqu\'un apprenant achève ce cours, Hyperstack émet une certification de chaque groupe sélectionné et l\'envoie par e-mail à l\'apprenant.';
$string['mapping:nogroups'] = 'Le compte Hyperstack n\'a aucun groupe de certifications. Créez-en d\'abord un dans Hyperstack.';
$string['mapping:saved'] = 'Groupes de certifications enregistrés.';
$string['past:button'] = 'Émettre pour les apprenants ayant déjà achevé le cours';
$string['past:help'] = 'Apprenants ayant achevé ce cours auparavant : {$a}. Les apprenants qui ont déjà une certification de ces groupes par ce cours n\'en reçoivent pas d\'autre.';
$string['past:queued'] = 'Certifications en file d\'attente : {$a}. Elles seront envoyées dans les prochaines minutes.';
$string['past:title'] = 'Apprenants ayant achevé le cours auparavant';
$string['pluginname'] = 'Hyperstack Credentials';
$string['privacy:metadata:hyperstack'] = 'Pour émettre une certification, les informations de l\'apprenant sont envoyées à Hyperstack, qui crée la certification et l\'envoie par e-mail à l\'apprenant.';
$string['privacy:metadata:hyperstack:email'] = 'L\'adresse e-mail de l\'apprenant, à laquelle la certification est envoyée.';
$string['privacy:metadata:hyperstack:fullname'] = 'Le nom complet de l\'apprenant, affiché sur la certification.';
$string['privacy:metadata:issue'] = 'Les certifications émises pour chaque apprenant et chaque cours, et le résultat de l\'émission.';
$string['privacy:metadata:issue:courseid'] = 'Le cours achevé par l\'apprenant.';
$string['privacy:metadata:issue:credentialurl'] = 'L\'adresse de la certification émise.';
$string['privacy:metadata:issue:grouptitle'] = 'Le groupe de certifications Hyperstack.';
$string['privacy:metadata:issue:message'] = 'La raison pour laquelle la certification n\'a pas été émise, le cas échéant.';
$string['privacy:metadata:issue:status'] = 'Si la certification a été émise.';
$string['privacy:metadata:issue:timecreated'] = 'Le moment où la certification a été mise en file d\'attente.';
$string['privacy:metadata:issue:timemodified'] = 'Le moment de la dernière modification du statut.';
$string['privacy:metadata:issue:userid'] = 'L\'apprenant.';
$string['privacy:path'] = 'Certifications Hyperstack';
$string['report:back'] = 'Retour aux groupes de certifications';
$string['report:details'] = 'Détails';
$string['report:empty'] = 'Aucune certification pour l\'instant. Elles apparaissent ici lorsque des apprenants achèvent le cours.';
$string['report:group'] = 'Groupe de certifications';
$string['report:learner'] = 'Apprenant';
$string['report:open'] = 'Voir qui a reçu une certification';
$string['report:retried'] = 'Remise en file d\'attente.';
$string['report:retry'] = 'Réessayer';
$string['report:status'] = 'Statut';
$string['report:title'] = 'Certifications émises';
$string['report:updated'] = 'Mis à jour';
$string['report:view'] = 'Voir la certification';
$string['settings:apikey'] = 'Clé API';
$string['settings:apikey_desc'] = 'Dans Hyperstack, ouvrez Paramètres → Développeurs et créez une clé API. Elle est stockée de façon chiffrée.';
$string['settings:apiurl'] = 'Adresse de l\'API';
$string['settings:apiurl_desc'] = 'Ne modifiez pas cette valeur, sauf si le support Hyperstack vous le demande.';
$string['settings:intro'] = 'Émettez des certificats et des badges Hyperstack lorsque des apprenants achèvent un cours. Un compte Hyperstack est requis ; son forfait gratuit couvre jusqu\'à 20 destinataires. Après avoir enregistré la clé API, <a href="{$a}">testez la connexion</a>. Les enseignants choisissent ensuite les groupes de certifications dans chaque cours, sous Plus → Certifications Hyperstack. L\'achèvement de cours est calculé par le cron, le cron doit donc être exécuté.';
$string['settings:open'] = 'Ouvrir les paramètres du plugin.';
$string['skip:unmapped'] = 'Le groupe de certifications n\'est plus sélectionné pour ce cours.';
$string['skip:userdeleted'] = 'Le compte de l\'apprenant a été supprimé.';
$string['skip:usersuspended'] = 'Le compte de l\'apprenant est suspendu.';
$string['status:exists'] = 'Déjà obtenue';
$string['status:failed'] = 'Échec';
$string['status:issued'] = 'Émise';
$string['status:queued'] = 'En file d\'attente';
$string['status:retrying'] = 'Nouvelle tentative';
$string['status:skipped'] = 'Ignorée';
$string['task:issue'] = 'Émettre une certification Hyperstack';
$string['test:failed'] = 'La connexion a échoué. {$a}';
$string['test:ok'] = 'Connecté au compte Hyperstack « {$a->name} ». Crédits restants : {$a->credits}.';
$string['test:title'] = 'Tester la connexion à Hyperstack';
$string['warn:completiondisabled'] = 'Le suivi d\'achèvement est désactivé pour ce cours, aucune certification n\'est donc émise. Activez-le dans les paramètres du cours.';
$string['warn:nocriteria'] = 'Ce cours n\'a aucune condition d\'achèvement, aucune certification n\'est donc émise. <a href="{$a}">Définir les conditions d\'achèvement du cours</a>.';
