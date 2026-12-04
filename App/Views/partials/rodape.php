<footer class="border-t border-slate-200 bg-white">
    <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-5 text-sm text-slate-500 sm:flex-row sm:px-6 lg:px-8">
        <p><?= e(APP_NAME) ?> &copy; <?= date('Y') ?></p>
        <a href="<?= url('/status') ?>" class="transition hover:text-primaria-600">Status do sistema</a>
    </div>
</footer>
