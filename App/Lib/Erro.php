<?php

namespace App\Lib;

use Throwable;

/**
 * Exibe a página de erro adequada (404, 500...).
 */
class Erro
{
    private int $codigo;
    private string $mensagem;
    private string $detalhe = '';

    public function __construct(Throwable $e)
    {
        $this->codigo   = in_array($e->getCode(), [404, 500], true) ? $e->getCode() : 500;
        $this->mensagem = $this->codigo === 404 ? $e->getMessage() : 'Ocorreu um erro inesperado. Tente novamente em instantes.';

        $origem = $e->getPrevious() ?? $e;

        // Erros 500 sempre vão para o log (docker compose logs app)
        if ($this->codigo === 500) {
            error_log((string) $origem);
        }

        // Em modo debug, mostra o erro real na tela (apenas erros 500)
        if (defined('APP_DEBUG') && APP_DEBUG && $this->codigo === 500) {
            $this->detalhe = $origem->getMessage() . ' em ' . $origem->getFile() . ':' . $origem->getLine();
        }
    }

    public function render(): void
    {
        http_response_code($this->codigo);

        $codigo   = $this->codigo;
        $mensagem = $this->mensagem;
        $detalhe  = $this->detalhe;

        require PATH . '/App/Views/error/erro.php';
        exit;
    }
}
