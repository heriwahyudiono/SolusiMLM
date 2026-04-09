<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="grid grid-2">
    <article class="card">
        <h1 class="section-title">Tambah Produk</h1>
        <p class="muted">Kelola daftar produk yang dapat dipesan anggota, termasuk harga dan stok.</p>
        <form class="form-grid" method="post" action="/admin/products">
            <?= csrf_field() ?>
            <label>SKU <input type="text" name="sku" required></label>
            <label>Nama <input type="text" name="name" required></label>
            <label>Harga <input type="number" name="price" min="0" step="1000" required></label>
            <label>Stok <input type="number" name="stock" min="0" required></label>
            <label>Uang Kembali <input type="number" name="commission_value" min="0" step="1000" required></label>
            <label>Keterangan <textarea name="description" rows="3"></textarea></label>
            <label><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
            <button class="btn" type="submit">Simpan Produk</button>
        </form>
    </article>
    <article class="card">
        <h2 class="section-title">Edit Produk</h2>
        <p class="muted">Perbarui data produk yang sudah tersedia.</p>
        <?php foreach ($products as $product): ?>
            <form class="card form-grid" style="box-shadow:none;margin-bottom:14px;" method="post" action="/admin/products/<?= esc($product['id']) ?>">
                <?= csrf_field() ?>
                <label>SKU <input type="text" name="sku" value="<?= esc($product['sku']) ?>" required></label>
                <label>Nama <input type="text" name="name" value="<?= esc($product['name']) ?>" required></label>
                <label>Harga <input type="number" name="price" value="<?= esc($product['price']) ?>" min="0" step="1000" required></label>
                <label>Stok <input type="number" name="stock" value="<?= esc($product['stock']) ?>" min="0" required></label>
                <label>Uang Kembali <input type="number" name="commission_value" value="<?= esc($product['commission_value']) ?>" min="0" step="1000" required></label>
                <label>Keterangan <textarea name="description" rows="3"><?= esc($product['description']) ?></textarea></label>
                <label><input type="checkbox" name="is_active" value="1" <?= (int) $product['is_active'] === 1 ? 'checked' : '' ?>> Aktif</label>
                <button class="btn warn" type="submit">Simpan Perubahan</button>
            </form>
        <?php endforeach; ?>
    </article>
</section>
<?= $this->endSection() ?>
