<?php

namespace App\Lib;

/**
 * Leitura segura dos dados da requisição.
 *
 * Use no lugar de $_POST['campo'] e $_GET['campo']:
 *
 *   $nome = Requisicao::post('nome');
 *
 * Por quê? Um atacante pode enviar "nome[]=x" e o PHP transforma isso
 * em ARRAY. Estes métodos sempre devolvem texto (string), nunca array.
 */
class Requisicao
{
    public static function post(string $campo): string
    {
        return self::texto($_POST[$campo] ?? '');
    }

    public static function get(string $campo): string
    {
        return self::texto($_GET[$campo] ?? '');
    }

    /** Método HTTP em maiúsculas: GET, POST... */
    public static function metodo(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public static function ehPost(): bool
    {
        return self::metodo() === 'POST';
    }

    /** Caminho da URL, sem a query string. Ex.: "/marca/editar/3" */
    public static function caminho(): string
    {
        $caminho = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

        return is_string($caminho) ? '/' . trim(rawurldecode($caminho), '/') : '/';
    }

    private static function texto(mixed $valor): string
    {
        return is_string($valor) ? $valor : '';
    }
}
