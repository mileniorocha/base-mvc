<?php
/**
 * @var array|null $usuario Usuário logado (id, nome, email) ou null se for visitante
 */
?>

<div class="cartao p-8">
    <?php if ($usuario): ?>

        <!-- Usuário logado -->
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Olá, <?= e($usuario['nome']) ?>!</h1>
        <p class="mt-2 text-slate-600">Bem-vindo(a) de volta. Escolha uma opção no menu ou acesse direto:</p>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="<?= url('/marca') ?>" class="btn btn-primario">Marcas</a>
        </div>

    <?php else: ?>

        <!-- Visitante -->
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Bem-vindo(a) ao <?= e(APP_NAME) ?></h1>
        <p class="mt-2 text-slate-600">Esta é a página inicial. Entre com sua conta para acessar as áreas restritas do sistema.</p>

        <div class="mt-6">
            <a href="<?= url('/login') ?>" class="btn btn-primario">Entrar</a>
        </div>

    <?php endif; ?>
</div>
