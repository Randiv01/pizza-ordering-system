<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Pizza King - <?= $this->renderSection('title') ?></title>
    <meta name="description" content="<?= $this->renderSection('description') ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">

    <link rel="stylesheet" href="<?= base_url('css/main.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="<?= $this->renderSection('body_class') ?>">

    <?= view('partials/navbar') ?>

    <?= $this->renderSection('content') ?>

    <?= view('partials/footer') ?>

    <script src="<?= base_url('js/main.js') ?>"></script>
</body>

</html>