<?php

/**
 * Funções auxiliares usadas nas Views.
 * Carregadas automaticamente pelo Composer (composer.json > autoload > files).
 */

use App\Lib\Csrf;

/** Monta uma URL completa da aplicação. Ex.: url('/login') */
function url(string $caminho = ''): string
{
    return APP_URL . '/' . ltrim($caminho, '/');
}

/**
 * URL de um arquivo dentro de public/ com "?v=" para o navegador
 * baixar a versão nova sempre que o arquivo mudar. Ex.: asset('/assets/css/app.css')
 */
function asset(string $caminho): string
{
    $arquivo = PATH . '/public/' . ltrim($caminho, '/');
    $versao  = is_file($arquivo) ? '?v=' . filemtime($arquivo) : '';

    return url($caminho) . $versao;
}

/** Escapa texto antes de exibir no HTML (evita XSS). */
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Campo oculto com o token CSRF. Use dentro de todo <form method="post">. */
function campoCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(Csrf::token()) . '">';
}

/** Data do banco no formato brasileiro. Ex.: "2026-12-03 14:30:00" -> "03/12/2026" */
function dataBr(?string $data, bool $comHora = false): string
{
    if (!$data) {
        return '';
    }

    return date($comHora ? 'd/m/Y H:i' : 'd/m/Y', strtotime($data));
}

/** Iniciais de um nome. Ex.: "Maria Souza" -> "MS" */
function iniciais(string $nome): string
{
    $partes = preg_split('/\s+/', trim($nome)) ?: [];
    $letras = mb_substr($partes[0] ?? '', 0, 1) . (count($partes) > 1 ? mb_substr(end($partes), 0, 1) : '');

    return mb_strtoupper($letras);
}

/** Selo colorido de status. Ex.: selo(true, 'Conectado') */
function selo(bool $ok, string $texto): string
{
    $classe = $ok ? 'selo-ok' : 'selo-erro';
    $ponto  = $ok ? 'bg-emerald-500' : 'bg-rose-500';

    return '<span class="selo ' . $classe . '"><span class="size-1.5 rounded-full ' . $ponto . '"></span>' . e($texto) . '</span>';
}
