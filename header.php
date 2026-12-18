<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($judulHalaman ?? NAMA_APLIKASI) ?> &middot; <?= NAMA_APLIKASI ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="navbar">
    <a class="brand" href="index.php"><?= NAMA_APLIKASI ?></a>
    <nav class="menu">
        <a href="index.php">Katalog</a>
        <a href="tambah.php">Tambah Buku</a>
        <?php if (isset($_SESSION["nama"])): ?>
            <span class="akun">
                <?= htmlspecialchars($_SESSION["nama"]) ?> &middot;
                <a href="logout.php">Keluar</a>
            </span>
        <?php endif; ?>
    </nav>
</header>


<footer class="footer">
    <p><?= NAMA_APLIKASI ?> &mdash; Praktikum 08, Pemrograman Web Native</p>
    <p>Tanggal server: <?= date("d-m-Y") ?></p>
</footer>
</body>
</html>
