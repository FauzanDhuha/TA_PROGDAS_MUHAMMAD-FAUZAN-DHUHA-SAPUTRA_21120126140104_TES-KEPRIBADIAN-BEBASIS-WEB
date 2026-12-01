<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#EEF2F0">
    <title><?= e($judulHalaman); ?> — Big Five</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="site-shell">
    <header class="site-header">
        <a class="brand" href="index.php?halaman=tes" aria-label="Big Five — halaman Tes">Big Five<span> / lembar refleksi</span></a>
        <nav class="tabs" aria-label="Navigasi utama">
            <?php foreach ($navItems as $key => $label): ?>
                <a class="tab<?= $halaman === $key ? ' is-active' : ''; ?>"
                   href="index.php?halaman=<?= e($key); ?>"
                   <?= $halaman === $key ? 'aria-current="page"' : ''; ?>><?= e($label); ?></a>
            <?php endforeach; ?>
        </nav>
    </header>
    <main id="konten">
<?php if ($halaman === 'tes'): ?>
        <?php require __DIR__ . '/test.php'; ?>
<?php elseif ($halaman === 'modul'): ?>
        <?php require __DIR__ . '/modules.php'; ?>
<?php else: ?>
        <?php require __DIR__ . '/about.php'; ?>
<?php endif; ?>
    </main>
    <footer class="site-footer">
        <p>Tes kepribadian Big Five versi pendek (IPIP-BFM-25 Indonesia) yang dibangun dengan konsep dari 8 modul praktikum pemrograman, untuk mengenal diri dan belajar, bukan untuk diagnosis.</p>
    </footer>
</div>
<script src="assets/js/app.js" defer></script>
</body>
</html>
