<?php
/**
 * @var array $status   Resultado das verificações (StatusController)
 * @var bool  $detalhes Exibe detalhes técnicos?
 */

$aplicacao = $status['aplicacao'];
$php       = $status['php'];
$banco     = $status['banco'];
$tudoOk    = $aplicacao['ok'] && $banco['ok'];
?>

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Status do sistema</h1>
        <p class="mt-1 text-sm text-slate-500">Verificado em <?= e($status['data_hora']) ?></p>
    </div>
    <a href="<?= url('/status/json') ?>" target="_blank" rel="noopener" class="btn btn-secundario">Ver em JSON</a>
</div>

<!-- Resumo -->
<?php if ($tudoOk): ?>
    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 font-semibold text-emerald-900">
        Todos os serviços estão funcionando.
    </div>
<?php else: ?>
    <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-5 font-semibold text-rose-900">
        Há serviços com problema.
    </div>
<?php endif; ?>

<?php if (!$detalhes): ?>

    <!-- Visitante: apenas o essencial -->
    <div class="grid gap-5 sm:grid-cols-2">
        <div class="cartao flex items-center justify-between">
            <span class="font-semibold text-slate-900">Aplicação</span>
            <?= selo(true, 'Online') ?>
        </div>
        <div class="cartao flex items-center justify-between">
            <span class="font-semibold text-slate-900">Banco de dados</span>
            <?= selo($banco['ok'], $banco['ok'] ? 'Conectado' : 'Desconectado') ?>
        </div>
    </div>
    <p class="mt-4 text-sm text-slate-500">Entre no sistema para ver os detalhes técnicos.</p>

<?php else: ?>

    <!-- Detalhes técnicos -->
    <div class="grid gap-5 md:grid-cols-3">

        <div class="cartao p-0">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold text-slate-900">Aplicação</h2>
                <?= selo(true, 'Online') ?>
            </div>
            <dl class="divide-y divide-slate-100 px-5 text-sm">
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Nome</dt>
                    <dd class="font-medium text-slate-900"><?= e($aplicacao['nome']) ?></dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Ambiente</dt>
                    <dd class="font-medium text-slate-900"><?= e($aplicacao['ambiente']) ?></dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Debug</dt>
                    <dd class="font-medium text-slate-900"><?= $aplicacao['debug'] ? 'Ligado' : 'Desligado' ?></dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">URL</dt>
                    <dd class="font-mono text-xs text-slate-900"><?= e($aplicacao['url']) ?></dd>
                </div>
            </dl>
        </div>

        <div class="cartao p-0">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold text-slate-900">PHP</h2>
                <?= selo(true, 'Ativo') ?>
            </div>
            <dl class="divide-y divide-slate-100 px-5 text-sm">
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Versão</dt>
                    <dd class="font-medium text-slate-900"><?= e($php['versao']) ?></dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Extensão pdo_mysql</dt>
                    <dd><?= selo($php['pdo_mysql'], $php['pdo_mysql'] ? 'Instalada' : 'Ausente') ?></dd>
                </div>
            </dl>
        </div>

        <div class="cartao p-0">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold text-slate-900">Banco de dados</h2>
                <?= selo($banco['ok'], $banco['ok'] ? 'Conectado' : 'Desconectado') ?>
            </div>
            <dl class="divide-y divide-slate-100 px-5 text-sm">
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Host</dt>
                    <dd class="font-mono text-xs text-slate-900"><?= e($banco['host']) ?></dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Banco</dt>
                    <dd class="font-mono text-xs text-slate-900"><?= e($banco['nome']) ?></dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Versão</dt>
                    <dd class="font-medium text-slate-900"><?= e($banco['versao'] ?? '-') ?></dd>
                </div>
            </dl>
        </div>

    </div>

    <?php if (!$banco['ok']): ?>
        <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
            <p class="font-semibold">Erro ao conectar no banco</p>
            <p class="mt-1 font-mono text-xs"><?= e($banco['mensagem']) ?></p>
        </div>
    <?php endif; ?>

<?php endif; ?>
