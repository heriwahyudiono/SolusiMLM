<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="toolbar">
    <a class="btn secondary" href="/admin">Halaman Pengelola</a>
    <a class="btn secondary" href="/admin/products">Produk</a>
    <a class="btn secondary" href="/admin/settings">Pengaturan</a>
    <a class="btn secondary" href="/admin/reports">Laporan</a>
</div>

<section class="grid grid-2">
    <article class="card">
        <h1 class="section-title">Tambah Paket</h1>
        <p class="muted">Isi data paket yang akan ditawarkan saat pendaftaran.</p>
        <form class="form-grid" method="post" action="/admin/packages">
            <?= csrf_field() ?>
            <label>Nama <input type="text" name="name" required></label>
            <label>Nama Singkat <input type="text" name="slug" required></label>
            <label>Harga <input type="number" name="price" min="0" step="1000" required></label>
            <label>Nilai Dasar <input type="number" name="bv" min="0" required></label>
            <label>Pemasukan Ajakan <input type="number" name="sponsor_bonus" min="0" step="1000" required></label>
            <label>Pemasukan Pasangan <input type="number" name="pairing_bonus" min="0" step="1000" required></label>
            <label>Urutan <input type="number" name="sort_order" min="0" value="0"></label>
            <label>Keterangan <textarea name="description" rows="3"></textarea></label>
            <label><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
            <button class="btn" type="submit">Simpan Paket</button>
        </form>
    </article>
    <article class="card">
        <h2 class="section-title">Paket yang Tersedia</h2>
        <p class="muted">Perbarui harga, keterangan, dan keadaan paket yang sudah tersedia.</p>
        <?php foreach ($packages as $package): ?>
            <form class="card form-grid" style="box-shadow:none;margin-bottom:14px;" method="post" action="/admin/packages/<?= esc($package['id']) ?>">
                <?= csrf_field() ?>
                <label>Nama <input type="text" name="name" value="<?= esc($package['name']) ?>" required></label>
                <label>Nama Singkat <input type="text" name="slug" value="<?= esc($package['slug']) ?>" required></label>
                <label>Harga <input type="number" name="price" value="<?= esc($package['price']) ?>" min="0" step="1000" required></label>
                <label>Nilai Dasar <input type="number" name="bv" value="<?= esc($package['bv']) ?>" min="0" required></label>
                <label>Pemasukan Ajakan <input type="number" name="sponsor_bonus" value="<?= esc($package['sponsor_bonus']) ?>" min="0" step="1000" required></label>
                <label>Pemasukan Pasangan <input type="number" name="pairing_bonus" value="<?= esc($package['pairing_bonus']) ?>" min="0" step="1000" required></label>
                <label>Urutan <input type="number" name="sort_order" value="<?= esc($package['sort_order']) ?>" min="0"></label>
                <label>Keterangan <textarea name="description" rows="3"><?= esc($package['description']) ?></textarea></label>
                <label><input type="checkbox" name="is_active" value="1" <?= (int) $package['is_active'] === 1 ? 'checked' : '' ?>> Aktif</label>
                <button class="btn warn" type="submit">Simpan Perubahan</button>
            </form>
        <?php endforeach; ?>
    </article>
</section>
<?= $this->endSection() ?>
