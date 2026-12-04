<?php

namespace App\Controllers;

use App\Lib\Auth;
use App\Lib\Mensagem;
use App\Lib\Requisicao;
use App\Lib\Seguranca;
use App\Models\DAO\UsuarioDAO;
use App\Services\LimiteLogin;

/**
 *   GET  /login         -> index()   formulário de login
 *   POST /login/entrar  -> entrar()  valida e autentica
 *   POST /login/sair    -> sair()    encerra a sessão
 */
class LoginController extends Controller
{
    public function index(): void
    {
        if (Auth::estaLogado()) {
            $this->redirect('/');
        }

        $this->render('login/index', ['titulo' => 'Entrar'], 'simples');
    }

    public function entrar(): void
    {
        $this->exigePost('/login');

        $email = mb_strtolower(trim(Requisicao::post('email')));
        $senha = Requisicao::post('senha');

        if ($email === '' || $senha === '') {
            Mensagem::aviso('Informe seu e-mail e sua senha.');
            $this->redirect('/login');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
            Mensagem::aviso('Digite um e-mail válido.');
            $this->redirect('/login');
        }

        $ip     = Seguranca::ip();
        $limite = new LimiteLogin();

        // A tentativa é registrada ANTES de conferir a senha: assim, várias
        // requisições ao mesmo tempo não conseguem passar do limite.
        $limite->registrarTentativa($ip, $email);

        if ($limite->excedeuLimite($ip, $email)) {
            Mensagem::erro('Muitas tentativas sem sucesso. Aguarde ' . $limite->minutosDeBloqueio() . ' minutos e tente novamente.');
            $this->redirect('/login');
        }

        $usuario = (new UsuarioDAO())->autenticar($email, $senha);

        if (!$usuario) {
            Mensagem::erro('E-mail ou senha incorretos.');
            $this->redirect('/login');
        }

        $limite->limpar($ip, $email);

        $destino = Auth::destinoAposLogin();
        Auth::logar($usuario);

        Mensagem::sucesso('Olá, ' . $usuario->getNome() . '! Login realizado com sucesso.');
        $this->redirect($destino);
    }

    public function sair(): void
    {
        $this->exigePost('/');

        Auth::deslogar();

        Mensagem::sucesso('Você saiu do sistema com segurança.');
        $this->redirect('/');
    }
}
