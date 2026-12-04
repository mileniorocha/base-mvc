<?php

namespace App\Services;

use App\Lib\Env;
use App\Models\DAO\LoginTentativaDAO;

/**
 * Proteção contra força bruta no login.
 *
 * Toda tentativa é registrada; um login certo apaga as tentativas daquele e-mail.
 * O login é bloqueado temporariamente quando, nos últimos LOGIN_BLOQUEIO_MINUTOS:
 *   - o mesmo IP tentou o mesmo e-mail mais de LOGIN_MAX_TENTATIVAS vezes, ou
 *   - o mesmo IP tentou e-mails variados mais de 3x LOGIN_MAX_TENTATIVAS vezes.
 *
 * Uso (registre ANTES de conferir a senha):
 *   $limite->registrarTentativa($ip, $email);
 *   if ($limite->excedeuLimite($ip, $email)) { ...bloqueado... }
 */
class LimiteLogin
{
    private LoginTentativaDAO $dao;
    private int $maximo;
    private int $minutos;

    public function __construct()
    {
        $this->dao     = new LoginTentativaDAO();
        $this->maximo  = (int) Env::get('LOGIN_MAX_TENTATIVAS', '5');
        $this->minutos = (int) Env::get('LOGIN_BLOQUEIO_MINUTOS', '15');
    }

    public function registrarTentativa(string $ip, string $email): void
    {
        $this->dao->registrar($ip, $email);
    }

    /** Conta a tentativa atual (já registrada) e as anteriores. */
    public function excedeuLimite(string $ip, string $email): bool
    {
        return $this->dao->contarRecentes($ip, $email, $this->minutos) > $this->maximo
            || $this->dao->contarRecentes($ip, null, $this->minutos) > $this->maximo * 3;
    }

    /** Após um login certo, zera as tentativas daquele e-mail naquele IP. */
    public function limpar(string $ip, string $email): void
    {
        $this->dao->limpar($ip, $email);
    }

    public function minutosDeBloqueio(): int
    {
        return $this->minutos;
    }
}
