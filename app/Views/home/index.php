<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="card hero">
    <div>
        <span class="badge"><?= esc($site['badge'] ?? 'Platform bisnis jaringan terpercaya') ?></span>
        <h1><?= esc($site['headline'] ?? 'Bangun jaringan penjualan yang profesional dan berkembang bersama tim Anda.') ?></h1>
        <p><?= esc($site['subheadline'] ?? '') ?></p>
        <div class="actions">
            <a class="btn" href="/register">Daftar Sekarang</a>
            <a class="btn secondary" href="/login">Masuk</a>
        </div>
    </div>
    <div class="card" style="background:#123a38;color:white;">
        <p class="muted" style="color:rgba(255,255,255,.7);margin-top:0;">Gambaran bisnis</p>
        <div class="stats">
            <div class="stat" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.12);">
                <span>Pengajak</span>
                <strong>Tercatat Rapi</strong>
            </div>
            <div class="stat" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.12);">
                <span>Tim</span>
                <strong>Tumbuh Bertahap</strong>
            </div>
            <div class="stat" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.12);">
                <span>Bonus</span>
                <strong>Tercatat Otomatis</strong>
            </div>
            <div class="stat" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.12);">
                <span>Produk</span>
                <strong>Siap Dipasarkan</strong>
            </div>
        </div>
    </div>
</section>

<section class="grid grid-2" style="margin-top:20px;">
    <article class="card">
        <h2 class="section-title">Cara Bergabung</h2>
        <p class="muted">Lengkapi formulir pendaftaran, pilih paket yang sesuai, lalu selesaikan pembayaran. Setelah akun aktif, Anda dapat mulai mengembangkan jaringan dan mendampingi anggota baru.</p>
    </article>
    <article class="card">
        <h2 class="section-title">Kontak dan Pembayaran</h2>
        <p class="muted">WhatsApp: <?= esc($site['contact_whatsapp'] ?? '-') ?></p>
        <p class="muted"><?= esc($site['manual_payment_instructions'] ?? '-') ?></p>
    </article>
</section>

<section class="grid grid-3" style="margin-top:20px;">
    <article class="card">
        <h2 class="section-title">Bonus Ajakan</h2>
        <p class="muted">Setiap anggota yang bergabung melalui Anda akan menambah peluang penghasilan sesuai ketentuan paket yang berlaku.</p>
    </article>
    <article class="card">
        <h2 class="section-title">Perkembangan Tim</h2>
        <p class="muted">Perkembangan tim dapat dipantau dengan lebih terarah sehingga pembinaan anggota berjalan rapi dan konsisten.</p>
    </article>
    <article class="card">
        <h2 class="section-title">Hasil dan Penjualan</h2>
        <p class="muted">Hasil dari bonus dan penjualan produk dicatat dengan rapi sehingga mudah dipantau kapan saja.</p>
    </article>
</section>

<section class="card" style="margin-top:20px;">
    <h2 class="section-title">Paket Keanggotaan</h2>
    <?php if ($packages === []): ?>
        <p class="empty">Paket belum tersedia.</p>
    <?php else: ?>
        <div class="grid grid-3">
            <?php foreach ($packages as $package): ?>
                <article class="card" style="box-shadow:none;">
                    <span class="tag"><?= esc($package['name']) ?></span>
                    <h3><?= currency_idr($package['price']) ?></h3>
                    <p class="muted"><?= esc($package['description']) ?></p>
                    <p>Nilai paket: <strong><?= esc($package['bv']) ?></strong></p>
                    <p>Bonus langsung: <strong><?= currency_idr($package['sponsor_bonus']) ?></strong></p>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="card" style="margin-top:20px;">
    <h2 class="section-title">Produk Pendukung</h2>
    <?php if ($products === []): ?>
        <p class="empty">Katalog produk belum tersedia.</p>
    <?php else: ?>
        <div class="grid grid-3">
            <?php foreach ($products as $product): ?>
                <article class="card" style="box-shadow:none;">
                    <span class="tag warn">Stok <?= esc($product['stock']) ?></span>
                    <h3><?= esc($product['name']) ?></h3>
                    <p class="muted"><?= esc($product['description']) ?></p>
                    <p><?= currency_idr($product['price']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
