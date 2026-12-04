<?php

namespace App\Lib;

use Exception;
use PDO;
use PDOException;

/**
 * Conexão única (Singleton) com o banco de dados via PDO.
 */
class Conexao
{
    private static ?PDO $conexao = null;

    private function __construct()
    {
    }

    public static function getConexao(): PDO
    {
        if (self::$conexao === null) {
            $dsn = sprintf(
                '%s:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                Env::get('DB_DRIVER', 'mysql'),
                Env::get('DB_HOST', 'localhost'),
                Env::get('DB_PORT', '3306'),
                Env::get('DB_NAME', '')
            );

            try {
                self::$conexao = new PDO($dsn, Env::get('DB_USER'), Env::get('DB_PASSWORD'), [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                throw new Exception('Erro de conexão com o banco de dados.', 500, $e);
            }
        }

        return self::$conexao;
    }
}
