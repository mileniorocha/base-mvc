<?php
/**
 * Formulário usado tanto para CADASTRAR quanto para EDITAR uma marca.
 *
 * @var \App\Models\Entidades\Marca $marca
 * @var array<string, string>       $erros  Erros de validação por campo
 * @var string                      $acao   Para onde o formulário envia
 * @var string                      $titulo
 */

$classeCampo = isset($erros['nome'])
    ? 'campo border-rose-400 focus:border-rose-500 focus:ring-rose-500/15'
    : 'campo';
?>

<div class="mx-auto max-w-xl">
    <a href="<?= url('/marca') ?>" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-primaria-600">
        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
        </svg>
        Voltar para marcas
    </a>

    <h1 class="mt-3 mb-6 text-2xl font-bold tracking-tight text-slate-900"><?= e($titulo) ?></h1>

    <form method="post" action="<?= url($acao) ?>" class="cartao space-y-6">
        <?= campoCsrf() ?>

        <div>
            <label for="nome" class="rotulo">Nome da marca</label>
            <input type="text" id="nome" name="nome" value="<?= e($marca->getNome()) ?>"
                   class="<?= $classeCampo ?>" maxlength="100" required autofocus
                   placeholder="Ex.: Acme"
                   <?= isset($erros['nome']) ? 'aria-invalid="true" aria-describedby="erro-nome"' : '' ?>>

            <?php if (isset($erros['nome'])): ?>
                <p id="erro-nome" class="mt-1.5 text-sm text-rose-600"><?= e($erros['nome']) ?></p>
            <?php endif; ?>
        </div>

        <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="<?= url('/marca') ?>" class="btn btn-secundario">Cancelar</a>
            <button type="submit" class="btn btn-primario">
                <?= $marca->getId() ? 'Salvar alterações' : 'Cadastrar' ?>
            </button>
        </div>
    </form>
</div>
