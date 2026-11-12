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
 * Spanish strings.
 *
 * @package    local_hyperstack
 * @copyright  2026 Hyperstack Inc.
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apierror'] = 'Hyperstack: {$a}';
$string['coursenav'] = 'Credenciales de Hyperstack';
$string['error:groups'] = 'No se pudieron cargar los grupos de credenciales desde Hyperstack: {$a}';
$string['error:invalidkey'] = 'Hyperstack no aceptó la clave de API. Compruebe la clave en la configuración del plugin.';
$string['error:lowbalance'] = 'La cuenta de Hyperstack no tiene créditos. Moodle lo intentará de nuevo más tarde.';
$string['error:network'] = 'No se pudo conectar con Hyperstack. Moodle lo intentará de nuevo más tarde.';
$string['error:notconfigured'] = 'No hay ninguna clave de API de Hyperstack guardada. Añada una en la configuración del plugin.';
$string['error:notconnected'] = 'Este sitio aún no está conectado a Hyperstack. Un administrador del sitio debe añadir la clave de API.';
$string['error:server'] = 'Hyperstack respondió con un error (HTTP {$a}).';
$string['error:unreadablekey'] = 'No se puede leer la clave de API guardada: la clave de cifrado del sitio cambió o el servidor web no puede leerla. Introduzca de nuevo la clave de API en la configuración del plugin.';
$string['exists'] = 'El estudiante ya tiene una credencial de este grupo en Hyperstack, por lo que no se envió una nueva.';
$string['hyperstack:manage'] = 'Gestionar las credenciales de Hyperstack en un curso';
$string['mapping:gone'] = '{$a} (ya no está en Hyperstack)';
$string['mapping:groups'] = 'Grupos de credenciales';
$string['mapping:help'] = 'Cuando un estudiante finaliza este curso, Hyperstack emite una credencial de cada grupo seleccionado y se la envía por correo electrónico.';
$string['mapping:nogroups'] = 'La cuenta de Hyperstack no tiene grupos de credenciales. Primero cree uno en Hyperstack.';
$string['mapping:saved'] = 'Grupos de credenciales guardados.';
$string['past:button'] = 'Emitir a quienes ya finalizaron';
$string['past:help'] = 'Estudiantes que finalizaron este curso antes: {$a}. A los estudiantes que ya tienen una credencial de estos grupos a través de este curso no se les envía otra.';
$string['past:queued'] = 'Credenciales en cola: {$a}. Se enviarán en los próximos minutos.';
$string['past:title'] = 'Estudiantes que finalizaron antes';
$string['pluginname'] = 'Hyperstack Credentials';
$string['privacy:metadata:hyperstack'] = 'Para emitir una credencial, los datos del estudiante se envían a Hyperstack, que crea la credencial y se la envía por correo electrónico al estudiante.';
$string['privacy:metadata:hyperstack:email'] = 'La dirección de correo electrónico del estudiante, a la que se envía la credencial.';
$string['privacy:metadata:hyperstack:fullname'] = 'El nombre completo del estudiante, que aparece en la credencial.';
$string['privacy:metadata:issue'] = 'Las credenciales emitidas a cada estudiante en cada curso y el resultado de la emisión.';
$string['privacy:metadata:issue:courseid'] = 'El curso que finalizó el estudiante.';
$string['privacy:metadata:issue:credentialurl'] = 'La dirección de la credencial emitida.';
$string['privacy:metadata:issue:grouptitle'] = 'El grupo de credenciales de Hyperstack.';
$string['privacy:metadata:issue:message'] = 'El motivo por el que no se emitió la credencial, si no se emitió.';
$string['privacy:metadata:issue:status'] = 'Si se emitió la credencial.';
$string['privacy:metadata:issue:timecreated'] = 'Cuándo se puso la credencial en cola.';
$string['privacy:metadata:issue:timemodified'] = 'Cuándo cambió el estado por última vez.';
$string['privacy:metadata:issue:userid'] = 'El estudiante.';
$string['privacy:path'] = 'Credenciales de Hyperstack';
$string['report:back'] = 'Volver a los grupos de credenciales';
$string['report:details'] = 'Detalles';
$string['report:empty'] = 'Aún no hay credenciales. Aparecen aquí cuando los estudiantes finalizan el curso.';
$string['report:group'] = 'Grupo de credenciales';
$string['report:learner'] = 'Estudiante';
$string['report:open'] = 'Ver quién recibió una credencial';
$string['report:retried'] = 'Puesta en cola de nuevo.';
$string['report:retry'] = 'Reintentar';
$string['report:status'] = 'Estado';
$string['report:title'] = 'Credenciales emitidas';
$string['report:updated'] = 'Actualizado';
$string['report:view'] = 'Ver credencial';
$string['settings:apikey'] = 'Clave de API';
$string['settings:apikey_desc'] = 'En Hyperstack, abra Configuración → Desarrolladores y cree una clave de API. Se guarda cifrada.';
$string['settings:apiurl'] = 'Dirección de la API';
$string['settings:apiurl_desc'] = 'Deje este valor como está, salvo que el soporte de Hyperstack le pida cambiarlo.';
$string['settings:intro'] = 'Emita certificados e insignias de Hyperstack cuando los estudiantes finalicen un curso. Se necesita una cuenta de Hyperstack; su plan gratuito cubre hasta 20 destinatarios. Después de guardar la clave de API, <a href="{$a}">pruebe la conexión</a>. Luego, los profesores eligen los grupos de credenciales en cada curso, en Más → Credenciales de Hyperstack. La finalización del curso se calcula mediante el cron, por lo que el cron debe ejecutarse.';
$string['settings:open'] = 'Abrir la configuración del plugin.';
$string['skip:unmapped'] = 'El grupo de credenciales ya no está seleccionado para este curso.';
$string['skip:userdeleted'] = 'La cuenta del estudiante se eliminó.';
$string['skip:usersuspended'] = 'La cuenta del estudiante está suspendida.';
$string['status:exists'] = 'Ya la tenía';
$string['status:failed'] = 'Fallida';
$string['status:issued'] = 'Emitida';
$string['status:queued'] = 'En cola';
$string['status:retrying'] = 'Reintentando';
$string['status:skipped'] = 'Omitida';
$string['task:issue'] = 'Emitir una credencial de Hyperstack';
$string['test:failed'] = 'La conexión falló. {$a}';
$string['test:ok'] = 'Conectado a la cuenta de Hyperstack "{$a->name}". Créditos restantes: {$a->credits}.';
$string['test:title'] = 'Probar la conexión con Hyperstack';
$string['warn:completiondisabled'] = 'El rastreo de finalización está desactivado en este curso, por lo que no se emiten credenciales. Actívelo en la configuración del curso.';
$string['warn:nocriteria'] = 'Este curso no tiene condiciones de finalización, por lo que no se emiten credenciales. <a href="{$a}">Establecer las condiciones de finalización del curso</a>.';
