<?php

namespace App\Lib;

use App\Models\Entidades\Usuario;

/**
 * Autenticação: quem está logado.
 */
class Auth
{
    public static function logar(Usuario $usuario): void
    {
        Sessao::renovarId();
        Csrf::renovar();

        $_SESSION['login_em'] = time();

        $_SESSION['usuario'] = [
            'id'    => $usuario->getId(),
            'nome'  => $usuario->getNome(),
            'email' => $usuario->getEmail(),
        ];
    }

    public static function deslogar(): void
    {
        // Apaga todos os dados e troca o ID da sessão
        $_SESSION = [];
        Sessao::renovarId();
    }

    public static function estaLogado(): bool
    {
        return isset($_SESSION['usuario']);
    }

    /** @return array{id: int, nome: string, email: string}|null */
    public static function usuario(): ?array
    {
        return $_SESSION['usuario'] ?? null;
    }

    /** Guarda a página que o visitante tentou abrir, para voltar a ela após o login. */
    public static function guardarDestino(string $caminho): void
    {
        $_SESSION['destino'] = $caminho;
    }

    public static function destinoAposLogin(): string
    {
        $destino = $_SESSION['destino'] ?? '/';
        unset($_SESSION['destino']);

        // Aceita apenas caminhos internos simples (ex.: /marca/editar/3)
        return preg_match('#^/[a-zA-Z0-9/_-]*\z#', $destino) ? $destino : '/';
    }
}
