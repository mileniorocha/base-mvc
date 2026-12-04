<?php
/**
 * Página de erro (404, 500), exibida pela classe App\Lib\Erro.
 *
 * @var int    $codigo   Código HTTP (404 ou 500)
 * @var string $mensagem Mensagem para o usuário
 * @var string $detalhe  Detalhe técnico (só com APP_DEBUG=true)
 */
$titulo = $codigo === 404 ? 'Página não encontrada' : 'Erro interno';
require PATH . '/App/Views/partials/head.php';
?>
<body class="grid min-h-screen place-items-center bg-slate-50 px-4 text-slate-800 antialiased">
    <div class="w-full max-w-lg text-center">
        <p class="text-7xl font-bold tracking-tight text-primaria-600">
            <?= $codigo ?>
        </p>
        <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900"><?= e($titulo) ?></h1>
        <p class="mt-2 text-slate-600"><?= e($mensagem) ?></p>

        <?php if ($detalhe): ?>
            <pre class="mt-6 overflow-x-auto rounded-xl bg-slate-900 p-4 text-left font-mono text-xs whitespace-pre-wrap text-rose-300"><?= e($detalhe) ?></pre>
        <?php endif; ?>

        <a href="<?= url('/') ?>" class="btn btn-primario mt-8">Voltar ao início</a>
    </div>
</body>
</html>
