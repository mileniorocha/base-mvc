<?php

namespace App\Controllers;

use App\App;
use App\Lib\Auth;
use App\Lib\Csrf;
use App\Lib\Mensagem;
use App\Lib\Requisicao;

/**
 * Controller base: todos os controllers herdam desta classe.
 */
abstract class Controller
{
    protected App $app;

    public function __construct(App $app)
    {
        $this->app = $app;
    }

    /**
     * Renderiza uma view dentro de um layout.
     *
     * @param string $view   Caminho dentro de App/Views, sem ".php". Ex.: 'home/index'
     * @param array  $dados  Variáveis disponíveis na view. Ex.: ['titulo' => 'Olá'] vira $titulo
     * @param string $layout 'padrao' (com menu) ou 'simples' (sem menu, ex.: tela de login)
     */
    protected function render(string $view, array $dados = [], string $layout = 'padrao'): void
    {
        extract($dados, EXTR_SKIP);

        // Variáveis disponíveis em todas as views e layouts
        $mensagens   = Mensagem::todas();
        $usuario     = Auth::usuario();
        $paginaAtual = $this->app->getController();

        require PATH . '/App/Views/layouts/' . $layout . '.php';
    }

    protected function redirect(string $caminho): never
    {
        header('Location: ' . url($caminho));
        exit;
    }

    /**
     * Use no início das ações (ou no construtor) que exigem login.
     */
    protected function exigeLogin(): void
    {
        if (Auth::estaLogado()) {
            return;
        }

        // Guarda o endereço para voltar a ele depois do login
        if (Requisicao::metodo() === 'GET') {
            Auth::guardarDestino(Requisicao::caminho());
        }

        // Não sobrescreve outro aviso (ex.: "sua sessão expirou")
        if (!Mensagem::existe()) {
            Mensagem::info('Entre com sua conta para acessar esta página.');
        }

        $this->redirect('/login');
    }

    /**
     * Use no início das ações que recebem formulários.
     * Garante que a requisição é POST e que o token CSRF é válido.
     *
     * @param string $voltarPara Para onde redirecionar se a requisição for inválida
     */
    protected function exigePost(string $voltarPara = '/'): void
    {
        if (!Requisicao::ehPost()) {
            $this->redirect($voltarPara);
        }

        if (!Csrf::valido(Requisicao::post('csrf'))) {
            Mensagem::erro('O formulário expirou. Atualize a página e tente novamente.');
            $this->redirect($voltarPara);
        }
    }
}
