<?php
/**
 * @var array $mensagens Lista de ['tipo' => ..., 'texto' => ...]
 *
 * Exibe as mensagens gravadas com Mensagem::sucesso(), erro(), aviso() e info().
 * Mensagens de erro ficam na tela até o usuário fechar; as demais somem sozinhas.
 */
if (empty($mensagens)) {
    return;
}

// tipo => [cores da caixa, cor do ícone, desenho do ícone]
$estilos = [
    'sucesso' => [
        'border-emerald-200 bg-emerald-50 text-emerald-900',
        'text-emerald-500',
        'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
    ],
    'erro' => [
        'border-rose-200 bg-rose-50 text-rose-900',
        'text-rose-500',
        'm9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
    ],
    'aviso' => [
        'border-amber-200 bg-amber-50 text-amber-900',
        'text-amber-500',
        'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z',
    ],
    'info' => [
        'border-sky-200 bg-sky-50 text-sky-900',
        'text-sky-500',
        'm11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z',
    ],
];
?>
<div class="mb-6 space-y-3">
    <?php foreach ($mensagens as $mensagem):
        [$caixa, $corIcone, $icone] = $estilos[$mensagem['tipo']] ?? $estilos['info'];
        $ehErro = $mensagem['tipo'] === 'erro';
    ?>
        <div data-mensagem <?= $ehErro ? '' : 'data-auto-fechar="1"' ?> role="<?= $ehErro ? 'alert' : 'status' ?>"
             class="flex items-start gap-3 rounded-xl border p-4 shadow-sm transition duration-300 <?= $caixa ?>">
            <svg class="mt-0.5 size-5 shrink-0 <?= $corIcone ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="<?= $icone ?>"/>
            </svg>
            <p class="flex-1 text-sm font-medium"><?= e($mensagem['texto']) ?></p>
            <button type="button" data-fechar aria-label="Fechar mensagem" class="-m-1 rounded-md p-1 opacity-60 transition hover:opacity-100">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    <?php endforeach; ?>
</div>
