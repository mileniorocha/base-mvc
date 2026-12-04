<?php

namespace App\Models\Entidades;

/**
 * Entidade: representa uma linha da tabela "marca".
 *
 * Os nomes dos atributos são iguais aos das colunas da tabela,
 * assim o PDO preenche o objeto sozinho (PDO::FETCH_CLASS).
 */
class Marca
{
    private ?int $id = null;
    private string $nome = '';
    private ?string $criado_em = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): void
    {
        $this->nome = $nome;
    }

    public function getCriadoEm(): ?string
    {
        return $this->criado_em;
    }
}
