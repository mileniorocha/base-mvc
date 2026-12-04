<div class="mb-6 flex items-center justify-center gap-2.5">
    <?php require PATH . '/App/Views/partials/logo.php'; ?>
    <span class="text-lg font-semibold text-slate-900"><?= e(APP_NAME) ?></span>
</div>

<div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
    <h1 class="text-lg font-semibold text-slate-900">Acessar o sistema</h1>
    <p class="mt-1 text-sm text-slate-500">Informe seu e-mail e sua senha.</p>

    <form method="post" action="<?= url('/login/entrar') ?>" class="mt-6 space-y-4">
        <?= campoCsrf() ?>

        <div>
            <label for="email" class="rotulo">E-mail</label>
            <input type="email" id="email" name="email" class="campo"
                   autocomplete="username" maxlength="150" required autofocus>
        </div>

        <div>
            <label for="senha" class="rotulo">Senha</label>
            <div class="relative">
                <input type="password" id="senha" name="senha" class="campo pr-10"
                       autocomplete="current-password" maxlength="255" required>
                <button type="button" data-mostrar-senha="senha" aria-label="Mostrar senha"
                        class="absolute inset-y-0 right-0 flex cursor-pointer items-center px-3 text-slate-400 transition hover:text-slate-600">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    </svg>
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-primario w-full">Entrar</button>
    </form>
</div>

<p class="mt-6 text-center text-sm">
    <a href="<?= url('/') ?>" class="text-slate-500 transition hover:text-slate-800">Voltar para a página inicial</a>
</p>

<?php if (APP_DEBUG): ?>
    <!-- Só aparece com APP_DEBUG=true -->
    <p class="mt-4 text-center text-xs text-slate-400">
        Teste: admin@admin.com / admin123
    </p>
<?php endif; ?>
