<?php

namespace App\Lib;

/**
 * Mensagens para o usuário ("flash messages").
 * São guardadas na sessão e aparecem uma única vez, na próxima página exibida.
 *
 *   Mensagem::sucesso('Marca cadastrada!');
 *   Mensagem::erro('Não foi possível excluir.');
 */
class Mensagem
{
    public static function sucesso(string $texto): void
    {
        self::adicionar('sucesso', $texto);
    }

    public static function erro(string $texto): void
    {
        self::adicionar('erro', $texto);
    }

    public static function aviso(string $texto): void
    {
        self::adicionar('aviso', $texto);
    }

    public static function info(string $texto): void
    {
        self::adicionar('info', $texto);
    }

    public static function existe(): bool
    {
        return !empty($_SESSION['mensagens']);
    }

    /**
     * Retorna as mensagens pendentes e as remove da sessão.
     *
     * @return array<int, array{tipo: string, texto: string}>
     */
    public static function todas(): array
    {
        $mensagens = $_SESSION['mensagens'] ?? [];
        unset($_SESSION['mensagens']);

        return $mensagens;
    }

    private static function adicionar(string $tipo, string $texto): void
    {
        $_SESSION['mensagens'][] = ['tipo' => $tipo, 'texto' => $texto];
    }
}
