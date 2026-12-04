<?php

/**
 * Front controller: TODA requisição passa por aqui (ver public/.htaccess).
 */

use App\App;
use App\Lib\Erro;
use App\Lib\Seguranca;
use App\Lib\Sessao;

define('PATH', dirname(__DIR__));

require PATH . '/vendor/autoload.php';
require PATH . '/App/Config/config.php';

Seguranca::enviarCabecalhos();
Sessao::iniciar();

try {
    (new App())->run();
} catch (Throwable $e) {
    (new Erro($e))->render();
}
