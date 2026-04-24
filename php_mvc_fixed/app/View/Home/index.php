<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <span class="badge">Dashboard</span>
        <h1><?= e($model['content']) ?></h1>
        <p class="muted"><?= e($model['description']) ?></p>
    </section>

    <section class="grid">
        <?php foreach ($model['menus'] as $menu): ?>
            <a class="menu-card" href="<?= e($menu['url']) ?>">
                <h3><?= e($menu['title']) ?></h3>
                <p class="muted"><?= e($menu['description']) ?></p>
            </a>
        <?php endforeach; ?>
    </section>

    <section class="card">
        <h3>Relasi Database</h3>
        <p class="muted">Kategori dan Supplier berelasi ke Produk. Produk berelasi ke Transaksi. Harga transaksi otomatis diambil dari harga produk, lalu total dihitung dari jumlah x harga satuan.</p>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
