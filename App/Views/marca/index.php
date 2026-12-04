<?php
/**
 * @var \App\Models\Entidades\Marca[] $marcas
 */
?>

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Marcas</h1>
        <p class="mt-1 text-sm text-slate-500">
            <?= count($marcas) === 1 ? '1 marca cadastrada' : count($marcas) . ' marcas cadastradas' ?>
        </p>
    </div>
    <a href="<?= url('/marca/cadastro') ?>" class="btn btn-primario">
        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        Nova marca
    </a>
</div>

<?php if (!$marcas): ?>

    <!-- Nenhuma marca ainda -->
    <div class="cartao py-16 text-center">
        <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-primaria-50 text-primaria-600">
            <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z"/>
            </svg>
        </span>
        <h2 class="mt-4 font-semibold text-slate-900">Nenhuma marca cadastrada</h2>
        <p class="mt-1 text-sm text-slate-500">Comece cadastrando a primeira marca.</p>
        <a href="<?= url('/marca/cadastro') ?>" class="btn btn-primario mt-6">Cadastrar marca</a>
    </div>

<?php else: ?>

    <div class="cartao overflow-hidden p-0">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                <tr>
                    <th class="px-5 py-3">Nome</th>
                    <th class="hidden px-5 py-3 sm:table-cell">Cadastrada em</th>
                    <th class="px-5 py-3 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($marcas as $marca): ?>
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-medium text-slate-900"><?= e($marca->getNome()) ?></td>
                        <td class="hidden px-5 py-3.5 text-slate-500 sm:table-cell"><?= e(dataBr($marca->getCriadoEm())) ?></td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-2">
                                <a href="<?= url('/marca/editar/' . $marca->getId()) ?>"
                                   class="rounded-lg px-3 py-1.5 text-sm font-medium text-primaria-700 transition hover:bg-primaria-50">
                                    Editar
                                </a>

                                <!-- Exclusão via POST + CSRF (nunca exclua por link/GET) -->
                                <form method="post" action="<?= url('/marca/excluir/' . $marca->getId()) ?>"
                                      data-confirmar-titulo="Excluir marca"
                                      data-confirmar="A marca &quot;<?= e($marca->getNome()) ?>&quot; será excluída. Esta ação não pode ser desfeita."
                                      data-confirmar-botao="Excluir">
                                    <?= campoCsrf() ?>
                                    <button type="submit" class="cursor-pointer rounded-lg px-3 py-1.5 text-sm font-medium text-rose-600 transition hover:bg-rose-50">
                                        Excluir
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php endif; ?>
