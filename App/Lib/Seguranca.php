<?php

namespace App\Lib;

/**
 * Cabeçalhos HTTP de segurança e utilidades relacionadas.
 */
class Seguranca
{
    public static function enviarCabecalhos(): void
    {
        header_remove('X-Powered-By');

        // Só carrega scripts, estilos e imagens do próprio site
        header(
            "Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; " .
            "img-src 'self' data:; font-src 'self'; connect-src 'self'; form-action 'self'; " .
            "frame-ancestors 'none'; base-uri 'self'; object-src 'none'"
        );

        // Impede que o site seja aberto dentro de um <iframe> (clickjacking)
        header('X-Frame-Options: DENY');

        // O navegador não tenta "adivinhar" o tipo do arquivo
        header('X-Content-Type-Options: nosniff');

        // Não envia a URL completa para outros sites
        header('Referrer-Policy: strict-origin-when-cross-origin');

        // Bloqueia recursos sensíveis do navegador que a aplicação não usa
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

        // Páginas dinâmicas não ficam em cache (evita ver dados após o logout com "voltar")
        header('Cache-Control: no-store, no-cache, must-revalidate');

        // Força HTTPS nas próximas visitas (apenas quando o site já usa HTTPS)
        if (str_starts_with(APP_URL, 'https://')) {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
    }

    /** IP de quem fez a requisição. */
    public static function ip(): string
    {
        // Não confiamos em X-Forwarded-For: qualquer pessoa pode falsificar esse cabeçalho
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
}
