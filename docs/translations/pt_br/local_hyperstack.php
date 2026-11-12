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
 * Brazilian Portuguese strings.
 *
 * @package    local_hyperstack
 * @copyright  2026 Hyperstack Inc.
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apierror'] = 'Hyperstack: {$a}';
$string['coursenav'] = 'Credenciais Hyperstack';
$string['error:groups'] = 'Não foi possível carregar os grupos de credenciais do Hyperstack: {$a}';
$string['error:invalidkey'] = 'O Hyperstack não aceitou a chave de API. Verifique a chave nas configurações do plugin.';
$string['error:lowbalance'] = 'A conta Hyperstack não tem mais créditos. O Moodle tentará novamente mais tarde.';
$string['error:network'] = 'Não foi possível conectar ao Hyperstack. O Moodle tentará novamente mais tarde.';
$string['error:notconfigured'] = 'Nenhuma chave de API do Hyperstack foi salva. Adicione uma nas configurações do plugin.';
$string['error:notconnected'] = 'Este site ainda não está conectado ao Hyperstack. Um administrador do site precisa adicionar a chave de API.';
$string['error:server'] = 'O Hyperstack respondeu com um erro (HTTP {$a}).';
$string['error:unreadablekey'] = 'Não é possível ler a chave de API salva: a chave de criptografia do site mudou ou o servidor web não consegue lê-la. Digite a chave de API novamente nas configurações do plugin.';
$string['exists'] = 'O aluno já tem uma credencial deste grupo no Hyperstack, por isso nenhuma nova foi enviada.';
$string['hyperstack:manage'] = 'Gerenciar credenciais Hyperstack em um curso';
$string['mapping:gone'] = '{$a} (não está mais no Hyperstack)';
$string['mapping:groups'] = 'Grupos de credenciais';
$string['mapping:help'] = 'Quando um aluno conclui este curso, o Hyperstack emite uma credencial de cada grupo que você selecionar e a envia por e-mail ao aluno.';
$string['mapping:nogroups'] = 'A conta Hyperstack não tem grupos de credenciais. Crie um no Hyperstack primeiro.';
$string['mapping:saved'] = 'Grupos de credenciais salvos.';
$string['past:button'] = 'Emitir para quem já concluiu';
$string['past:help'] = 'Alunos que já concluíram este curso: {$a}. Os alunos que já têm uma credencial destes grupos por meio deste curso não recebem outra.';
$string['past:queued'] = 'Credenciais na fila: {$a}. Elas serão enviadas nos próximos minutos.';
$string['past:title'] = 'Alunos que concluíram antes';
$string['pluginname'] = 'Hyperstack Credentials';
$string['privacy:metadata:hyperstack'] = 'Para emitir uma credencial, os dados do aluno são enviados ao Hyperstack, que cria a credencial e a envia por e-mail ao aluno.';
$string['privacy:metadata:hyperstack:email'] = 'O endereço de e-mail do aluno, para onde a credencial é enviada.';
$string['privacy:metadata:hyperstack:fullname'] = 'O nome completo do aluno, mostrado na credencial.';
$string['privacy:metadata:issue'] = 'As credenciais emitidas para cada aluno em cada curso e o resultado da emissão.';
$string['privacy:metadata:issue:courseid'] = 'O curso que o aluno concluiu.';
$string['privacy:metadata:issue:credentialurl'] = 'O endereço da credencial emitida.';
$string['privacy:metadata:issue:grouptitle'] = 'O grupo de credenciais do Hyperstack.';
$string['privacy:metadata:issue:message'] = 'O motivo pelo qual a credencial não foi emitida, se não foi.';
$string['privacy:metadata:issue:status'] = 'Se a credencial foi emitida.';
$string['privacy:metadata:issue:timecreated'] = 'Quando a credencial entrou na fila.';
$string['privacy:metadata:issue:timemodified'] = 'Quando o status mudou pela última vez.';
$string['privacy:metadata:issue:userid'] = 'O aluno.';
$string['privacy:path'] = 'Credenciais Hyperstack';
$string['report:back'] = 'Voltar aos grupos de credenciais';
$string['report:details'] = 'Detalhes';
$string['report:empty'] = 'Ainda não há credenciais. Elas aparecem aqui quando os alunos concluem o curso.';
$string['report:group'] = 'Grupo de credenciais';
$string['report:learner'] = 'Aluno';
$string['report:open'] = 'Ver quem recebeu uma credencial';
$string['report:retried'] = 'Colocado na fila novamente.';
$string['report:retry'] = 'Tentar novamente';
$string['report:status'] = 'Status';
$string['report:title'] = 'Credenciais emitidas';
$string['report:updated'] = 'Atualizado';
$string['report:view'] = 'Ver credencial';
$string['settings:apikey'] = 'Chave de API';
$string['settings:apikey_desc'] = 'No Hyperstack, abra Configurações → Desenvolvedores e crie uma chave de API. Ela é armazenada de forma criptografada.';
$string['settings:apiurl'] = 'Endereço da API';
$string['settings:apiurl_desc'] = 'Não altere este valor, a menos que o suporte do Hyperstack peça.';
$string['settings:intro'] = 'Emita certificados e selos do Hyperstack quando os alunos concluírem um curso. É necessária uma conta Hyperstack; o plano gratuito cobre até 20 destinatários. Depois de salvar a chave de API, <a href="{$a}">teste a conexão</a>. Em seguida, os professores escolhem os grupos de credenciais em cada curso, em Mais → Credenciais Hyperstack. A conclusão de curso é calculada pelo cron, por isso o cron precisa estar em execução.';
$string['settings:open'] = 'Abrir as configurações do plugin.';
$string['skip:unmapped'] = 'O grupo de credenciais não está mais selecionado para este curso.';
$string['skip:userdeleted'] = 'A conta do aluno foi excluída.';
$string['skip:usersuspended'] = 'A conta do aluno está suspensa.';
$string['status:exists'] = 'Já tinha';
$string['status:failed'] = 'Falhou';
$string['status:issued'] = 'Emitida';
$string['status:queued'] = 'Na fila';
$string['status:retrying'] = 'Tentando novamente';
$string['status:skipped'] = 'Ignorada';
$string['task:issue'] = 'Emitir uma credencial Hyperstack';
$string['test:failed'] = 'A conexão falhou. {$a}';
$string['test:ok'] = 'Conectado à conta Hyperstack "{$a->name}". Créditos restantes: {$a->credits}.';
$string['test:title'] = 'Testar a conexão com o Hyperstack';
$string['warn:completiondisabled'] = 'O acompanhamento de conclusão está desativado neste curso, por isso nenhuma credencial é emitida. Ative-o nas configurações do curso.';
$string['warn:nocriteria'] = 'Este curso não tem condições de conclusão, por isso nenhuma credencial é emitida. <a href="{$a}">Defina as condições de conclusão do curso</a>.';
