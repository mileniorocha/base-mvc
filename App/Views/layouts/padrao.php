<?php
/**
 * Layout padrão: menu no topo, conteúdo no meio e rodapé.
 * A variável $view (definida no Controller::render) indica qual página carregar.
 *
 * @var string $view Caminho da view dentro de App/Views (ex.: 'home/index')
 */
require PATH . '/App/Views/partials/head.php';
?>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800 antialiased">

    <?php require PATH . '/App/Views/partials/menu.php'; ?>

    <main class="flex-1">
        <div class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            <?php require PATH . '/App/Views/partials/mensagens.php'; ?>
            <?php require PATH . '/App/Views/' . $view . '.php'; ?>
        </div>
    </main>

    <?php require PATH . '/App/Views/partials/rodape.php'; ?>
    <?php require PATH . '/App/Views/partials/confirmacao.php'; ?>

</body>
</html>
