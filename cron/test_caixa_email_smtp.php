<?php
/**
 * Teste de envio SMTP — CLI: php cron/test_caixa_email_smtp.php
 * HTTP: http://localhost/bag/cron/test_caixa_email_smtp.php?token=SEU_TOKEN
 */
define('CAIXA_EMAIL_WORKER_HTTP', true);

require_once dirname(__DIR__) . '/views/includes/caixa_email/caixa_email_loader.php';
require_once dirname(__DIR__) . '/views/includes/caixa_email/smtp_mailer.php';

$cfg = caixa_email_config();

if (php_sapi_name() !== 'cli') {
    $token = $_GET['token'] ?? '';
    if ($token === '' || $token !== ($cfg['cron_token'] ?? '')) {
        http_response_code(403);
        exit('Token inválido');
    }
}

$smtp = $cfg['smtp'] ?? [];
if (empty($smtp['ativo'])) {
    exit("SMTP desativado em config/caixa_email.php\n");
}

$from = trim($cfg['remetente_email'] ?? $smtp['usuario'] ?? '');
$nome = trim($cfg['remetente_nome'] ?? 'iVone ERP');
$dest = $cfg['destinatarios'] ?? [];
if (empty($dest)) {
    exit("Sem destinatários em config/caixa_email.php\n");
}

$assunto = 'Teste iVone ERP - e-mail caixa ' . date('d/m/Y H:i:s');
$html = '<p>Este é um e-mail de teste do <strong>iVone ERP</strong> (caixa / SMTP).</p>'
    . '<p>Se recebeu esta mensagem, o envio está configurado corretamente.</p>';

$result = caixa_smtp_enviar($smtp, $from, $nome, $dest, $assunto, $html);

if ($result['ok']) {
    caixa_email_log('TESTE SMTP OK -> ' . implode(', ', $dest));
    echo "OK — e-mail de teste enviado para: " . implode(', ', $dest) . "\n";
} else {
    caixa_email_log('TESTE SMTP FALHA: ' . ($result['erro'] ?? ''));
    echo "FALHA: " . ($result['erro'] ?? 'desconhecido') . "\n";
    exit(1);
}
