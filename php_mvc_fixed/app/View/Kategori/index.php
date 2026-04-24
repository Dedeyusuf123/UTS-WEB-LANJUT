<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <span class="badge" style="background: #1a5f3a; color: white;">Master Data</span>
        <h1 style="color: #0a3622;"><?= e($model['heading']) ?></h1>
        <div class="toolbar">
            <p class="muted">Data kategori tersimpan di tabel <b style="color: #1a5f3a;">kategori</b> dan berelasi dengan tabel <b style="color: #1a5f3a;">produk</b>.</p>
            <a class="btn" href="/kategori/tambah" style="background: #1a5f3a; color: white; border: none; padding: 8px 16px; text-decoration: none; border-radius: 4px; display: inline-block;">+ Tambah Kategori</a>
        </div>

        <div class="table-wrap">
            <table style="border-collapse: collapse; width: 100%; border: 1px solid #2d6a4f;">
                <thead style="background: #1a5f3a; color: white;">
                    <tr>
                        <th style="padding: 12px; border: 1px solid #2d6a4f; text-align: left;">No</th>
                        <th style="padding: 12px; border: 1px solid #2d6a4f; text-align: left;">Nama Kategori</th>
                        <th style="padding: 12px; border: 1px solid #2d6a4f; text-align: left;">Deskripsi</th>
                        <th style="padding: 12px; border: 1px solid #2d6a4f; text-align: right;">Jumlah Produk</th>
                        <th style="padding: 12px; border: 1px solid #2d6a4f; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($model['items'])): ?>
                        <tr>
                            <td colspan="5" class="muted" style="padding: 12px; text-align: center; color: #666;">Belum ada data kategori.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($model['items'] as $index => $item): ?>
                        <tr style="background: <?= $index % 2 == 0 ? '#f0f7f3' : '#e2f0e8'; ?>;">
                            <td style="padding: 10px; border: 1px solid #c8e0d4;"><?= $index + 1 ?></td>
                            <td style="padding: 10px; border: 1px solid #c8e0d4; font-weight: bold; color: #1a5f3a;"><?= e($item['nama_kategori']) ?></td>
                            <td style="padding: 10px; border: 1px solid #c8e0d4;"><?= e($item['deskripsi']) ?></td>
                            <td style="padding: 10px; border: 1px solid #c8e0d4; text-align: right; font-weight: bold; color: #1a5f3a;"><?= e($item['jumlah_produk'] ?? 0) ?></td>
                            <td style="padding: 10px; border: 1px solid #c8e0d4; text-align: center;">
                                <a class="btn btn-secondary btn-small" href="/kategori/edit?id=<?= e($item['id']) ?>" style="background: #2d6a4f; color: white; padding: 4px 10px; text-decoration: none; border-radius: 4px; margin-right: 5px; display: inline-block;">Edit</a>
                                <form class="inline-form" method="POST" action="/kategori/hapus?id=<?= e($item['id']) ?>" onsubmit="return confirm('Hapus kategori ini?')" style="display: inline;">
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
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    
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
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 14px;
    }
    
    tr:hover {
        background: #c8e0d4 !important;
        transition: background 0.2s;
    }
    
    /* Badge styling tambahan jika belum ada di header */
    .badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
        margin-bottom: 10px;
    }
    
    @media (max-width: 768px) {
        .toolbar {
            flex-direction: column;
            gap: 10px;
            align-items: flex-start;
        }
        
        th, td {
            font-size: 12px;
            padding: 8px;
        }
        
        .btn-small {
            font-size: 11px;
            padding: 3px 8px;
        }
    }
</style>

<?php require __DIR__ . '/../partials/footer.php'; ?>