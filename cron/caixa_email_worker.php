<?php
/**
 * Worker CLI — processa um job de e-mail de caixa.
 * Uso: php cron/caixa_email_worker.php /caminho/job.json
 */
if (php_sapi_name() !== 'cli' && !defined('CAIXA_EMAIL_WORKER_HTTP')) {
    exit(1);
}

$jobFile = $argv[1] ?? ($_GET['file'] ?? '');
if ($jobFile === '' || !is_file($jobFile)) {
    exit(1);
}

// Impedir path traversal
$realJob = realpath($jobFile);
$queueDir = realpath(dirname(__DIR__) . '/storage/queue/caixa_emails');
if ($realJob === false || $queueDir === false || strpos($realJob, $queueDir) !== 0) {
    exit(1);
}

require_once dirname(__DIR__) . '/views/includes/caixa_email/caixa_email_loader.php';
require_once dirname(__DIR__) . '/views/includes/caixa_email/caixa_relatorios.php';

caixa_email_processar_job_file($realJob);
exit(0);
