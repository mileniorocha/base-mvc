<?php

namespace App\Lib;

/**
 * Inicialização segura da sessão PHP.
 */
class Sessao
{
    public static function iniciar(): void
    {
        session_name('BASEMVC_SESSID');

        session_set_cookie_params([
            'lifetime' => 0,                                    // expira ao fechar o navegador
            'path'     => '/',
            'secure'   => str_starts_with(APP_URL, 'https://'), // só via HTTPS quando disponível
            'httponly' => true,                                 // JavaScript não lê o cookie
            'samesite' => 'Lax',                                // dificulta CSRF
        ]);

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        session_start();

        self::verificarExpiracao();
    }

    /** Gera um novo ID de sessão e descarta o antigo (evita "session fixation"). */
    public static function renovarId(): void
    {
        session_regenerate_id(true);
    }

    /**
     * Desloga o usuário quando:
     *   - ficou parado mais que SESSION_LIFETIME minutos (inatividade), ou
     *   - está logado há mais de SESSION_MAX_HORAS horas, mesmo usando o sistema.
     */
    private static function verificarExpiracao(): void
    {
        $agora = time();

        if (Auth::estaLogado()) {
            $limiteInatividade = (int) Env::get('SESSION_LIFETIME', '30') * 60;
            $limiteTotal       = (int) Env::get('SESSION_MAX_HORAS', '8') * 3600;

            $parado    = $agora - ($_SESSION['ultimo_acesso'] ?? $agora);
            $logadoHa  = $agora - ($_SESSION['login_em'] ?? $agora);

            if ($parado > $limiteInatividade) {
                Auth::deslogar();
                Mensagem::aviso('Sua sessão expirou por inatividade. Entre novamente.');
            } elseif ($logadoHa > $limiteTotal) {
                Auth::deslogar();
                Mensagem::aviso('Sua sessão expirou. Entre novamente.');
            }
        }

        $_SESSION['ultimo_acesso'] = $agora;
    }
}
