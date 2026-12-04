<?php

namespace App\Controllers;

use App\App;
use App\Lib\Mensagem;
use App\Lib\Requisicao;
use App\Models\DAO\MarcaDAO;
use App\Models\Entidades\Marca;
use App\Models\Validacao\MarcaValidador;
use Exception;
use PDOException;

/**
 * Cadastro de marcas (CRUD). Use como MODELO para os próximos cadastros.
 *
 *   GET  /marca                 -> index()      lista as marcas
 *   GET  /marca/cadastro        -> cadastro()   formulário de nova marca
 *   POST /marca/salvar          -> salvar()     grava a nova marca
 *   GET  /marca/editar/{id}     -> editar()     formulário de edição
 *   POST /marca/atualizar/{id}  -> atualizar()  grava a edição
 *   POST /marca/excluir/{id}    -> excluir()    remove a marca
 */
class MarcaController extends Controller
{
    private MarcaDAO $dao;
    private MarcaValidador $validador;

    public function __construct(App $app)
    {
        parent::__construct($app);

        // Todas as ações deste controller exigem login
        $this->exigeLogin();

        $this->dao       = new MarcaDAO();
        $this->validador = new MarcaValidador($this->dao);
    }

    public function index(): void
    {
        $this->render('marca/index', [
            'titulo' => 'Marcas',
            'marcas' => $this->dao->listar(),
        ]);
    }

    public function cadastro(): void
    {
        $this->exibirFormulario(new Marca());
    }

    public function salvar(): void
    {
        $this->exigePost('/marca');

        $marca = new Marca();
        $this->preencher($marca);

        $erros = $this->validador->validar($marca);

        if ($erros) {
            $this->exibirFormulario($marca, $erros);
            return;
        }

        $this->dao->salvar($marca);

        Mensagem::sucesso('Marca "' . $marca->getNome() . '" cadastrada com sucesso.');
        $this->redirect('/marca');
    }

    public function editar(string $id = ''): void
    {
        $this->exibirFormulario($this->buscarOuFalhar($id));
    }

    public function atualizar(string $id = ''): void
    {
        $this->exigePost('/marca');

        $marca = $this->buscarOuFalhar($id);
        $this->preencher($marca);

        $erros = $this->validador->validar($marca);

        if ($erros) {
            $this->exibirFormulario($marca, $erros);
            return;
        }

        $this->dao->atualizar($marca);

        Mensagem::sucesso('Marca "' . $marca->getNome() . '" atualizada com sucesso.');
        $this->redirect('/marca');
    }

    public function excluir(string $id = ''): void
    {
        $this->exigePost('/marca');

        $marca = $this->buscarOuFalhar($id);

        try {
            $this->dao->excluir($marca->getId());
            Mensagem::sucesso('Marca "' . $marca->getNome() . '" excluída.');
        } catch (PDOException $e) {
            // 23000 = violação de chave estrangeira (ex.: existem produtos usando esta marca)
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            Mensagem::erro('Não é possível excluir "' . $marca->getNome() . '": existem registros vinculados a ela.');
        }

        $this->redirect('/marca');
    }

    // ---------------------------------------------------------
    // Métodos auxiliares (private: não viram rotas)
    // ---------------------------------------------------------

    /** Copia os dados do formulário para a entidade. */
    private function preencher(Marca $marca): void
    {
        // Remove espaços extras: "  Nova   Marca " -> "Nova Marca"
        $nome = preg_replace('/\s+/', ' ', trim(Requisicao::post('nome')));

        $marca->setNome($nome);
    }

    private function exibirFormulario(Marca $marca, array $erros = []): void
    {
        $this->render('marca/formulario', [
            'titulo' => $marca->getId() ? 'Editar marca' : 'Nova marca',
            'marca'  => $marca,
            'erros'  => $erros,
            'acao'   => $marca->getId() ? '/marca/atualizar/' . $marca->getId() : '/marca/salvar',
        ]);
    }

    private function buscarOuFalhar(string $id): Marca
    {
        $marca = ctype_digit($id) ? $this->dao->buscar((int) $id) : null;

        if (!$marca) {
            throw new Exception('Marca não encontrada.', 404);
        }

        return $marca;
    }
}
