<?php
if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('selected')) {
    function selected($value, $expected): string
    {
        return (string) $value === (string) $expected ? 'selected' : '';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($model['title'] ?? 'Aplikasi MVC Database') ?></title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f8;
            color: #1f2937;
        }
        .navbar {
            background: #111827;
            color: white;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin-right: 14px;
            font-size: 14px;
        }
        .brand {
            font-weight: bold;
            font-size: 18px;
        }
        .container {
            width: min(1180px, 94%);
            margin: 28px auto;
        }
        .card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
            margin-bottom: 18px;
        }
        h1, h2, h3 { margin-top: 0; }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }
        .menu-card {
            display: block;
            text-decoration: none;
            color: #1f2937;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px;
            background: #fff;
        }
        .menu-card:hover { border-color: #111827; }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            background: #e5e7eb;
            font-size: 12px;
            margin-bottom: 8px;
        }
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }
        .btn {
            display: inline-block;
            background: #111827;
            color: #fff;
            text-decoration: none;
            border: 0;
            border-radius: 8px;
            padding: 10px 14px;
            cursor: pointer;
            font-size: 14px;
            line-height: 1.2;
        }
        .btn-secondary { background: #6b7280; }
        .btn-danger { background: #b91c1c; }
        .btn-small { padding: 7px 10px; font-size: 13px; }
        .inline-form { display: inline; }
        .form-group { margin-bottom: 14px; }
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font: inherit;
            background: white;
        }
        textarea {
            min-height: 90px;
            resize: vertical;
        }
        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
        }
        .table-wrap { overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 820px;
        }
        th, td {
            border-bottom: 1px solid #e5e7eb;
            padding: 12px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #f9fafb;
            font-weight: bold;
        }
        tr:hover td { background: #f9fafb; }
        .text-right { text-align: right; }
        .muted { color: #6b7280; }
        .alert {
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .footer {
            text-align: center;
            color: #6b7280;
            font-size: 13px;
            padding: 18px;
        }
        @media (max-width: 700px) {
            table { font-size: 13px; }
            th, td { padding: 9px; }
        }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="brand">PHP MVC Database</div>
    <div>
        <a href="/">Home</a>
        <a href="/kategori">Kategori</a>
        <a href="/produk">Produk</a>
        <a href="/supplier">Supplier</a>
        <a href="/transaksi">Transaksi</a>
    </div>
</nav>
<?php if (!empty($_SESSION['flash_success'])): ?>
    <main class="container" style="margin-bottom: 0;">
        <div class="alert alert-success"><?= e($_SESSION['flash_success']) ?></div>
    </main>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>
<?php if (!empty($_SESSION['flash_error'])): ?>
    <main class="container" style="margin-bottom: 0;">
        <div class="alert alert-error"><?= e($_SESSION['flash_error']) ?></div>
    </main>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>
