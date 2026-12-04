<?php
/**
 * Layout simples: sem menu, conteúdo centralizado.
 * Usado na tela de login. Ex.: $this->render('login/index', [...], 'simples');
 *
 * @var string $view Caminho da view dentro de App/Views (ex.: 'login/index')
 */
require PATH . '/App/Views/partials/head.php';
?>
<body class="flex min-h-screen flex-col items-center justify-center bg-slate-100 px-4 py-10 text-slate-800 antialiased">
    <main class="w-full max-w-sm">
        <?php require PATH . '/App/Views/partials/mensagens.php'; ?>
        <?php require PATH . '/App/Views/' . $view . '.php'; ?>
    </main>
</body>
</html>
