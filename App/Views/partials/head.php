<?php /** @var string|null $titulo Título da página */ ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(!empty($titulo) ? $titulo . ' · ' . APP_NAME : APP_NAME) ?></title>
    <link rel="icon" href="<?= asset('/assets/img/favicon.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= asset('/assets/css/app.css') ?>">
    <script src="<?= asset('/assets/js/app.js') ?>" defer></script>
</head>
