<?php

/**
 * Variáveis recebidas do Controller::render()
 * @var array|null $usuario     Usuário logado ou null
 * @var string     $paginaAtual Controller da página atual (ex.: 'home')
 */

// Links do menu: 'controller' => ['endereço', 'texto']
$links = ['home' => ['/', 'Home']];

// Links que só aparecem para quem está logado
if ($usuario) {
    $links['marca'] = ['/marca', 'Marcas'];
}

$links['status'] = ['/status', 'Status'];

$classeLink = fn (string $chave) => $chave === $paginaAtual
    ? 'bg-primaria-50 text-primaria-700'
    : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900';
?>
<header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/80 backdrop-blur-md">
    <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">

        <!-- Logo e nome do sistema -->
        <a href="<?= url('/') ?>" class="flex items-center gap-2.5 text-lg font-bold tracking-tight text-slate-900">
            <?php require PATH . '/App/Views/partials/logo.php'; ?>
            <?= e(APP_NAME) ?>
        </a>

        <!-- Links (computador) -->
        <div class="hidden flex-1 items-center gap-1 md:flex">
            <?php foreach ($links as $chave => [$href, $texto]): ?>
                <a href="<?= url($href) ?>" class="rounded-lg px-3 py-2 text-sm font-medium transition <?= $classeLink($chave) ?>"><?= e($texto) ?></a>
            <?php endforeach; ?>
        </div>

        <!-- Usuário (computador) -->
        <div class="hidden items-center gap-3 md:flex">
            <?php if ($usuario): ?>
                <div class="flex items-center gap-2.5">
                    <span class="grid size-9 place-items-center rounded-full bg-primaria-600 text-sm font-semibold text-white">
                        <?= e(iniciais($usuario['nome'])) ?>
                    </span>
                    <div class="leading-tight">
                        <p class="text-sm font-semibold text-slate-900"><?= e($usuario['nome']) ?></p>
                        <p class="text-xs text-slate-500"><?= e($usuario['email']) ?></p>
                    </div>
                </div>
                <form method="post" action="<?= url('/login/sair') ?>">
                    <?= campoCsrf() ?>
                    <button type="submit" class="btn btn-secundario py-2">Sair</button>
                </form>
            <?php else: ?>
                <a href="<?= url('/login') ?>" class="btn btn-primario py-2">Entrar</a>
            <?php endif; ?>
        </div>

        <!-- Botão do menu (celular) -->
        <button type="button" data-menu-toggle="menu-celular" aria-expanded="false" aria-label="Abrir menu"
                class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 md:hidden">
            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
            </svg>
        </button>
    </nav>

    <!-- Menu (celular) -->
    <div id="menu-celular" class="hidden border-t border-slate-200 bg-white px-4 py-3 md:hidden">
        <?php foreach ($links as $chave => [$href, $texto]): ?>
            <a href="<?= url($href) ?>" class="block rounded-lg px-3 py-2 text-sm font-medium <?= $classeLink($chave) ?>"><?= e($texto) ?></a>
        <?php endforeach; ?>

        <div class="mt-3 border-t border-slate-200 pt-3">
            <?php if ($usuario): ?>
                <p class="px-3 text-sm font-semibold text-slate-900"><?= e($usuario['nome']) ?></p>
                <p class="px-3 pb-3 text-xs text-slate-500"><?= e($usuario['email']) ?></p>
                <form method="post" action="<?= url('/login/sair') ?>">
                    <?= campoCsrf() ?>
                    <button type="submit" class="btn btn-secundario w-full">Sair</button>
                </form>
            <?php else: ?>
                <a href="<?= url('/login') ?>" class="btn btn-primario w-full">Entrar</a>
            <?php endif; ?>
        </div>
    </div>
</header>
