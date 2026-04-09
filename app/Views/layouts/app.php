<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Solusi Mitra') ?></title>
    <style>
        :root {
            --bg: #f6f4ef;
            --paper: #fffdfa;
            --ink: #122326;
            --muted: #5f6d6f;
            --line: #d7d2c7;
            --brand: #0f766e;
            --brand-dark: #0b4f4a;
            --accent: #f59e0b;
            --danger: #c2410c;
            --shadow: 0 18px 60px rgba(18, 35, 38, 0.08);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(15, 118, 110, 0.18), transparent 32%),
                linear-gradient(180deg, #f6f4ef 0%, #efeae0 100%);
        }
        a { color: inherit; text-decoration: none; }
        .shell { width: min(1180px, calc(100% - 32px)); margin: 0 auto; }
        .topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(14px);
            background: rgba(246, 244, 239, 0.88);
            border-bottom: 1px solid rgba(18, 35, 38, 0.08);
        }
        .topbar-inner {
            display: flex;
            gap: 20px;
            align-items: center;
            justify-content: space-between;
            padding: 16px 0;
        }
        .brand {
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .nav {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }
        .nav a, .nav span {
            padding: 10px 14px;
            border-radius: 999px;
            color: var(--muted);
        }
        .nav a.active, .nav a:hover {
            background: var(--brand);
            color: white;
        }
        main { padding: 28px 0 56px; }
        .card {
            background: var(--paper);
            border: 1px solid rgba(18, 35, 38, 0.08);
            border-radius: 24px;
            box-shadow: var(--shadow);
            padding: 24px;
        }
        .grid { display: grid; gap: 20px; }
        .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .hero {
            display: grid;
            gap: 28px;
            grid-template-columns: 1.2fr .8fr;
            align-items: center;
            padding: 34px;
        }
        .hero h1 {
            margin: 0 0 16px;
            font-size: clamp(2.4rem, 5vw, 4.8rem);
            line-height: .94;
        }
        .hero p, .muted { color: var(--muted); }
        .badge {
            display: inline-flex;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(15, 118, 110, 0.1);
            color: var(--brand-dark);
            font-weight: 700;
            margin-bottom: 16px;
        }
        .actions { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 22px; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 999px;
            padding: 12px 18px;
            font-weight: 700;
            cursor: pointer;
            background: var(--brand);
            color: white;
        }
        .btn.secondary { background: rgba(18, 35, 38, 0.08); color: var(--ink); }
        .btn.warn { background: var(--accent); color: #1f2937; }
        .btn.danger { background: var(--danger); color: white; }
        .stats {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .stat {
            padding: 18px;
            border-radius: 20px;
            background: #fcfaf4;
            border: 1px solid var(--line);
        }
        .stat strong { display: block; font-size: 1.8rem; margin-top: 8px; }
        .section-title { margin: 0 0 14px; font-size: 1.5rem; }
        .table-wrap { overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }
        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid rgba(18, 35, 38, 0.08);
            text-align: left;
            vertical-align: top;
        }
        th { color: var(--muted); font-weight: 700; }
        .tag {
            display: inline-flex;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(15, 118, 110, 0.1);
            color: var(--brand-dark);
            font-size: 0.85rem;
            font-weight: 700;
        }
        .tag.warn { background: rgba(245, 158, 11, 0.16); color: #92400e; }
        .tag.danger { background: rgba(194, 65, 12, 0.12); color: #9a3412; }
        .flash {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 16px;
            font-weight: 600;
        }
        .flash.success { background: rgba(15, 118, 110, 0.12); color: var(--brand-dark); }
        .flash.error { background: rgba(194, 65, 12, 0.12); color: #9a3412; }
        .form-grid { display: grid; gap: 14px; }
        .toolbar { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px; }
        label { display: grid; gap: 8px; font-weight: 600; }
        input, select, textarea {
            width: 100%;
            border-radius: 14px;
            border: 1px solid var(--line);
            padding: 12px 14px;
            font: inherit;
            background: white;
        }
        .empty { color: var(--muted); font-style: italic; }
        footer { padding: 24px 0 44px; color: var(--muted); }
        @media (max-width: 900px) {
            .grid-2, .grid-3, .hero { grid-template-columns: 1fr; }
            .topbar-inner { align-items: flex-start; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="shell topbar-inner">
            <a class="brand" href="/">Solusi Mitra</a>
            <nav class="nav">
                <a href="/">Beranda</a>
                <?php if (! is_logged_in()): ?>
                    <a href="/register">Daftar</a>
                    <a href="/login">Masuk</a>
                <?php else: ?>
                    <?php if (is_admin()): ?>
                        <a href="/admin">Pengelola</a>
                    <?php endif; ?>
                    <a href="/member">Akun Saya</a>
                    <span><?= esc(auth_user()['name'] ?? '') ?></span>
                    <a href="/logout">Keluar</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="shell">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="flash success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="flash error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php if (is_logged_in()): ?>
            <div class="toolbar">
                <?php if (is_admin()): ?>
                    <a class="btn secondary" href="/admin">Halaman Pengelola</a>
                    <a class="btn secondary" href="/admin/members">Anggota</a>
                    <a class="btn secondary" href="/admin/packages">Paket</a>
                    <a class="btn secondary" href="/admin/products">Produk</a>
                    <a class="btn secondary" href="/admin/settings">Pengaturan</a>
                    <a class="btn secondary" href="/admin/reports">Ringkasan</a>
                    <?php if ((auth_user()['role'] ?? '') === 'super_admin'): ?>
                        <a class="btn secondary" href="/admin/users">Akun Pengelola</a>
                    <?php endif; ?>
                <?php endif; ?>
                <a class="btn secondary" href="/member">Halaman Utama</a>
                <a class="btn secondary" href="/member/profile">Data Diri</a>
                <a class="btn secondary" href="/member/network">Tim</a>
                <a class="btn secondary" href="/member/wallet">Saldo</a>
                <a class="btn secondary" href="/member/payments">Pembayaran</a>
                <a class="btn secondary" href="/member/products">Belanja</a>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <footer class="shell">
        Aplikasi untuk pendaftaran, pembayaran, dan penjualan.
    </footer>
</body>
</html>
