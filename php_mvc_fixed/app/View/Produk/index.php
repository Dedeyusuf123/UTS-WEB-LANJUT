<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <span class="badge" style="background: #1a5f3a; color: white;">Master Data</span>
        <h1 style="color: #0a3622;"><?= e($model['heading']) ?></h1>
        <div class="toolbar">
            <p class="muted">Produk menampilkan relasi dari tabel <b style="color: #1a5f3a;">kategori</b> dan <b style="color: #1a5f3a;">supplier</b>.</p>
            <a class="btn" href="/produk/tambah" style="background: #1a5f3a; color: white; border: none;">+ Tambah Produk</a>
        </div>

        <div class="table-wrap">
            <table style="border-collapse: collapse; width: 100%; border: 1px solid #2d6a4f;">
                <thead style="background: #1a5f3a; color: white;">
                    <tr>
                        <th style="padding: 12px; border: 1px solid #2d6a4f;">No</th>
                        <th style="padding: 12px; border: 1px solid #2d6a4f;">Kode</th>
                        <th style="padding: 12px; border: 1px solid #2d6a4f;">Nama Produk</th>
                        <th style="padding: 12px; border: 1px solid #2d6a4f;">Kategori</th>
                        <th style="padding: 12px; border: 1px solid #2d6a4f;">Supplier</th>
                        <th style="padding: 12px; border: 1px solid #2d6a4f; text-align: right;">Harga</th>
                        <th style="padding: 12px; border: 1px solid #2d6a4f; text-align: right;">Stok</th>
                        <th style="padding: 12px; border: 1px solid #2d6a4f;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($model['items'])): ?>
                        <tr>
                            <td colspan="8" class="muted" style="padding: 12px; text-align: center; color: #666;">Belum ada data produk.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($model['items'] as $index => $item): ?>
                        <tr style="background: <?= $index % 2 == 0 ? '#f0f7f3' : '#e2f0e8'; ?>;">
                            <td style="padding: 10px; border: 1px solid #c8e0d4;"><?= $index + 1 ?></td>
                            <td style="padding: 10px; border: 1px solid #c8e0d4;"><?= e($item['kode_produk']) ?></td>
                            <td style="padding: 10px; border: 1px solid #c8e0d4;"><?= e($item['nama_produk']) ?></td>
                            <td style="padding: 10px; border: 1px solid #c8e0d4;"><?= e($item['nama_kategori']) ?></td>
                            <td style="padding: 10px; border: 1px solid #c8e0d4;"><?= e($item['nama_supplier']) ?></td>
                            <td style="padding: 10px; border: 1px solid #c8e0d4; text-align: right; font-weight: bold; color: #1a5f3a;">Rp <?= number_format((float) $item['harga'], 0, ',', '.') ?></td>
                            <td style="padding: 10px; border: 1px solid #c8e0d4; text-align: right;"><?= e($item['stok']) ?></td>
                            <td style="padding: 10px; border: 1px solid #c8e0d4;">
                                <a class="btn btn-secondary btn-small" href="/produk/edit?id=<?= e($item['id']) ?>" style="background: #2d6a4f; color: white; padding: 4px 10px; text-decoration: none; border-radius: 4px; margin-right: 5px;">Edit</a>
                                <form class="inline-form" method="POST" action="/produk/hapus?id=<?= e($item['id']) ?>" onsubmit="return confirm('Hapus produk ini?')" style="display: inline;">
                                    <button class="btn btn-danger btn-small" type="submit" style="background: #dc3545; color: white; border: none; padding: 4px 10px; border-radius: 4px; cursor: pointer;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<style>
    .card {
        background: #ffffff;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(26, 95, 58, 0.1);
        border: 1px solid #2d6a4f;
    }
    
    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 20px 0;
        padding-bottom: 15px;
        border-bottom: 2px solid #1a5f3a;
    }
    
    .muted {
        color: #555;
        margin: 0;
    }
    
    .btn:hover {
        opacity: 0.9;
        transform: translateY(-1px);
        transition: all 0.2s;
    }
    
    .inline-form {
        display: inline;
    }
    
    .table-wrap {
        overflow-x: auto;
        margin-top: 20px;
    }
    
    table {
        font-family: Arial, sans-serif;
    }
    
    tr:hover {
        background: #c8e0d4 !important;
        transition: background 0.2s;
    }
</style>

<?php require __DIR__ . '/../partials/footer.php'; ?>