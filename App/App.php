<?php

namespace App;

use App\Lib\Requisicao;
use Exception;

/**
 * Roteador simples.
 *
 * A URL segue o padrão:  /controller/acao/param1/param2...
 *
 *   /               -> HomeController::index()
 *   /login          -> LoginController::index()
 *   /login/entrar   -> LoginController::entrar()
 *   /marca/editar/3 -> MarcaController::editar('3')
 */
class App
{
    private string $controller = 'home';
    private string $acao = 'index';
    private array $params = [];

    public function __construct()
    {
        $this->lerUrl();
    }

    public function run(): void
    {
        $nomeClasse = '\\App\\Controllers\\' . ucfirst($this->controller) . 'Controller';

        if (!class_exists($nomeClasse)) {
            throw new Exception('O endereço que você tentou acessar não existe.', 404);
        }

        $controller = new $nomeClasse($this);

        // is_callable respeita a visibilidade: só métodos "public" viram rotas
        if (!is_callable([$controller, $this->acao])) {
            throw new Exception('O endereço que você tentou acessar não existe.', 404);
        }

        $controller->{$this->acao}(...$this->params);
    }

    /**
     * Lê o caminho da URL (ex.: /marca/editar/3).
     * Usa o caminho real da requisição, e não a query string,
     * para que "?url=..." não consiga trocar a rota.
     */
    private function lerUrl(): void
    {
        $caminho = trim(Requisicao::caminho(), '/');

        if ($caminho === '') {
            return;
        }

        $partes = explode('/', $caminho);

        // Apenas letras e números no nome do controller e da ação
        $this->controller = preg_replace('/[^a-zA-Z0-9]/', '', array_shift($partes)) ?: 'home';
        $this->acao       = preg_replace('/[^a-zA-Z0-9]/', '', array_shift($partes) ?? '') ?: 'index';
        $this->params     = array_values($partes);
    }

    public function getController(): string
    {
        return $this->controller;
    }

    public function getAcao(): string
    {
        return $this->acao;
    }
}
