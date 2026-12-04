<?php

/**
 * Configurações globais da aplicação.
 * Os valores vêm do arquivo .env (veja .env.example).
 */

use App\Lib\Env;

Env::carregar(PATH . '/.env');

define('APP_NAME', Env::get('APP_NAME', 'Base MVC'));
define('APP_URL', rtrim(Env::get('APP_URL', 'http://localhost:8080'), '/'));
define('APP_DEBUG', Env::get('APP_DEBUG', 'false') === 'true');

// Exibe erros na tela apenas em modo debug
ini_set('display_errors', APP_DEBUG ? '1' : '0');
error_reporting(E_ALL);

date_default_timezone_set('America/Sao_Paulo');

// Em produção, recusa rodar com configurações inseguras
if (Env::get('APP_ENV') === 'producao') {
    $problemas = [];

    if (APP_DEBUG) {
        $problemas[] = 'APP_DEBUG deve ser false';
    }

    if (str_starts_with((string) Env::get('DB_PASSWORD'), 'troque_')) {
        $problemas[] = 'DB_PASSWORD ainda é a senha de exemplo do .env.example';
    }

    if ($problemas) {
        http_response_code(500);
        exit('Configuração insegura para produção: ' . implode('; ', $problemas) . '.');
    }
}
