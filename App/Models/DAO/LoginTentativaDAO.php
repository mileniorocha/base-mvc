<?php

namespace App\Models\DAO;

/**
 * Registra as tentativas de login para bloquear ataques de força bruta.
 * Um login certo apaga as tentativas (ver Services/LimiteLogin).
 */
class LoginTentativaDAO extends BaseDAO
{
    /**
     * Quantas tentativas houve nos últimos X minutos.
     * Se $email for null, conta todas as tentativas daquele IP.
     */
    public function contarRecentes(string $ip, ?string $email, int $minutos): int
    {
        $sql    = 'SELECT COUNT(*) FROM login_tentativa
                   WHERE ip = :ip AND criado_em > (NOW() - INTERVAL :minutos MINUTE)';
        $params = [':ip' => $ip, ':minutos' => $minutos];

        if ($email !== null) {
            $sql .= ' AND email = :email';
            $params[':email'] = $email;
        }

        return (int) $this->query($sql, $params)->fetchColumn();
    }

    public function registrar(string $ip, string $email): void
    {
        $this->query(
            'INSERT INTO login_tentativa (ip, email) VALUES (:ip, :email)',
            [':ip' => $ip, ':email' => mb_substr($email, 0, 150)]
        );

        // Faxina: remove registros com mais de 1 dia
        $this->query('DELETE FROM login_tentativa WHERE criado_em < (NOW() - INTERVAL 1 DAY)');
    }

    /** Após um login certo, zera as tentativas daquele e-mail naquele IP. */
    public function limpar(string $ip, string $email): void
    {
        $this->query(
            'DELETE FROM login_tentativa WHERE ip = :ip AND email = :email',
            [':ip' => $ip, ':email' => $email]
        );
    }
}
