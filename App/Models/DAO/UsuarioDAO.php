<?php

namespace App\Models\DAO;

use App\Models\Entidades\Usuario;
use PDO;

/**
 * DAO (Data Access Object): concentra o SQL da tabela "usuario".
 */
class UsuarioDAO extends BaseDAO
{
    public function buscarPorEmail(string $email): ?Usuario
    {
        $stmt = $this->query('SELECT * FROM usuario WHERE email = :email', [':email' => $email]);

        return $stmt->fetchObject(Usuario::class) ?: null;
    }

    /**
     * Retorna o usuário se e-mail e senha estiverem corretos; caso contrário, null.
     */
    public function autenticar(string $email, string $senha): ?Usuario
    {
        $usuario = $this->buscarPorEmail($email);

        if (!$usuario) {
            // E-mail não existe: calcula um hash mesmo assim, com o mesmo custo de uma
            // verificação real. A resposta demora o mesmo tempo e ninguém consegue
            // descobrir quais e-mails estão cadastrados medindo o tempo (ataque de tempo).
            password_hash($senha, PASSWORD_DEFAULT);
            return null;
        }

        if (!password_verify($senha, $usuario->getSenha())) {
            return null;
        }

        // Se o PHP passou a usar um algoritmo/custo mais forte, atualiza o hash salvo
        if (password_needs_rehash($usuario->getSenha(), PASSWORD_DEFAULT)) {
            $this->atualizarSenha($usuario->getId(), $senha);
        }

        return $usuario;
    }

    /** @return Usuario[] */
    public function listar(): array
    {
        return $this->query('SELECT * FROM usuario ORDER BY nome')
            ->fetchAll(PDO::FETCH_CLASS, Usuario::class);
    }

    public function salvar(Usuario $usuario): int
    {
        $this->query(
            'INSERT INTO usuario (nome, email, senha) VALUES (:nome, :email, :senha)',
            [
                ':nome'  => $usuario->getNome(),
                ':email' => $usuario->getEmail(),
                ':senha' => password_hash($usuario->getSenha(), PASSWORD_DEFAULT),
            ]
        );

        return (int) $this->conexao->lastInsertId();
    }

    public function atualizarSenha(int $id, string $senha): void
    {
        $this->query(
            'UPDATE usuario SET senha = :senha WHERE id = :id',
            [':senha' => password_hash($senha, PASSWORD_DEFAULT), ':id' => $id]
        );
    }
}
