<?php

namespace App\Models\DAO;

use App\Models\Entidades\Marca;
use PDO;

/**
 * DAO da tabela "marca": todo o SQL das marcas fica aqui.
 */
class MarcaDAO extends BaseDAO
{
    /** @return Marca[] */
    public function listar(): array
    {
        return $this->query('SELECT * FROM marca ORDER BY nome')
            ->fetchAll(PDO::FETCH_CLASS, Marca::class);
    }

    public function buscar(int $id): ?Marca
    {
        $stmt = $this->query('SELECT * FROM marca WHERE id = :id', [':id' => $id]);

        return $stmt->fetchObject(Marca::class) ?: null;
    }

    /**
     * Verifica se já existe outra marca com o mesmo nome.
     * Na edição, passe o id da marca atual para ela não "conflitar com ela mesma".
     */
    public function existeNome(string $nome, ?int $ignorarId = null): bool
    {
        $stmt = $this->query(
            'SELECT COUNT(*) FROM marca WHERE nome = :nome AND id <> :id',
            [':nome' => $nome, ':id' => $ignorarId ?? 0]
        );

        return $stmt->fetchColumn() > 0;
    }

    public function salvar(Marca $marca): int
    {
        $this->query('INSERT INTO marca (nome) VALUES (:nome)', [':nome' => $marca->getNome()]);

        return (int) $this->conexao->lastInsertId();
    }

    public function atualizar(Marca $marca): void
    {
        $this->query(
            'UPDATE marca SET nome = :nome WHERE id = :id',
            [':nome' => $marca->getNome(), ':id' => $marca->getId()]
        );
    }

    public function excluir(int $id): void
    {
        $this->query('DELETE FROM marca WHERE id = :id', [':id' => $id]);
    }
}
