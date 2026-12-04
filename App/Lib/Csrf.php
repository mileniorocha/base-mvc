<?php

namespace App\Lib;

/**
 * Proteção contra CSRF (Cross-Site Request Forgery).
 *
 * Todo formulário POST envia um token secreto guardado na sessão.
 * Um site malicioso não conhece esse token, então não consegue
 * enviar formulários em nome do usuário.
 *
 * Na view:       <?= campoCsrf() ?>
 * No controller: $this->exigePost('/voltar-para');
 */
class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf'];
    }

    public static function valido(mixed $token): bool
    {
        return is_string($token) && $token !== '' && hash_equals($_SESSION['csrf'] ?? '', $token);
    }

    /** Descarta o token atual; um novo será gerado no próximo formulário. */
    public static function renovar(): void
    {
        unset($_SESSION['csrf']);
    }
}
