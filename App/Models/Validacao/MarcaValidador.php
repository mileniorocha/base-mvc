<?php

namespace App\Models\Validacao;

use App\Models\DAO\MarcaDAO;
use App\Models\Entidades\Marca;

/**
 * Regras de validação de uma marca.
 * Retorna os erros por campo: ['nome' => 'Informe o nome da marca.']
 * Lista vazia = dados válidos.
 */
class MarcaValidador
{
    public function __construct(private MarcaDAO $dao)
    {
    }

    /** @return array<string, string> */
    public function validar(Marca $marca): array
    {
        $erros = [];
        $nome  = $marca->getNome();

        if ($nome === '') {
            $erros['nome'] = 'Informe o nome da marca.';
        } elseif (mb_strlen($nome) < 2) {
            $erros['nome'] = 'O nome deve ter pelo menos 2 caracteres.';
        } elseif (mb_strlen($nome) > 100) {
            $erros['nome'] = 'O nome deve ter no máximo 100 caracteres.';
        } elseif ($this->dao->existeNome($nome, $marca->getId())) {
            $erros['nome'] = 'Já existe uma marca com este nome.';
        }

        return $erros;
    }
}
