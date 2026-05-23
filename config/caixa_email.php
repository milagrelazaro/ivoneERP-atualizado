<?php
/**
 * E-mails automáticos de caixa (abertura / fecho).
 * Copie destinatarios com e-mails do gestor. Se vazio, usa o e-mail da tabela empresa.
 */
return [
    'ativo' => true,

    // E-mails do gestor (pode listar vários)
    'destinatarios' => [
        'emiltonmuholove845@gmail.com',
        'milagrelazaro1@gmail.com',
    ],

    'remetente_email' => 'muholove.eng@gmail.com',
    'remetente_nome' => 'iVone ERP - Óptica Visão Moderna',

    // Gmail — palavra-passe de app (Conta Google → Segurança → Verificação em 2 passos)
    'smtp' => [
        'ativo' => true,
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'encryption' => 'tls',
        'usuario' => 'muholove.eng@gmail.com',
        'senha' => 'xewqeswppfkwkmtj',
    ],

    // Caminho do PHP (WAMP). Deixe vazio para deteção automática.
    'php_bin' => '',

    // Limites para não sobrecarregar o e-mail
    'max_linhas_stock' => 80,
    'max_linhas_criticos' => 40,

    // Token para processar fila via HTTP (opcional / cron)
    'cron_token' => 'altere-este-token-caixa-email',
];
