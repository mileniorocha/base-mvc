<?php

namespace App\Models\DAO;

use App\Lib\Conexao;
use PDO;
use PDOStatement;

/**
 * DAO base: os DAOs herdam a conexão e o método query().
 *
 * SEMPRE use parâmetros (:nome) em vez de concatenar valores no SQL,
 * isso evita SQL Injection.
 */
abstract class BaseDAO
{
    protected PDO $conexao;

    public function __construct()
    {
        $this->conexao = Conexao::getConexao();
    }

    /**
     * Executa um SQL com parâmetros.
     *
     * Ex.: $this->query('SELECT * FROM usuario WHERE id = :id', [':id' => 1]);
     */
    protected function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }
}
