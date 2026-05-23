<?php
/**
 * Processa todos os jobs pendentes (agendar no Agendador de Tarefas Windows a cada 5 min).
 * http://localhost/bag/cron/process_caixa_email_queue.php?token=SEU_TOKEN
 */
define('CAIXA_EMAIL_WORKER_HTTP', true);

require_once dirname(__DIR__) . '/views/includes/caixa_email/caixa_email_loader.php';
require_once dirname(__DIR__) . '/views/includes/caixa_email/caixa_relatorios.php';

$cfg = caixa_email_config();
$token = $_GET['token'] ?? '';
if ($token === '' || $token !== ($cfg['cron_token'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

$dir = caixa_email_queue_dir();
$files = glob($dir . '/job_*.json') ?: [];
$done = 0;
foreach ($files as $file) {
    if (caixa_email_processar_job_file($file)) {
        $done++;
    }
}
header('Content-Type: text/plain; charset=utf-8');
echo "Processados: $done\n";
