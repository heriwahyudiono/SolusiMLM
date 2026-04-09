<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="grid grid-2">
    <article class="card">
        <h1 class="section-title">Belanja Produk</h1>
        <p class="muted">Pilih produk yang tersedia, tentukan jumlahnya, lalu simpan pesanan Anda.</p>
        <form class="form-grid" method="post" action="/member/orders">
            <?= csrf_field() ?>
            <label>Produk
                <select name="product_id" required>
                    <option value="">Pilih produk</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?= esc($product['id']) ?>">
                            <?= esc($product['name']) ?> - <?= currency_idr($product['price']) ?> - stok <?= esc($product['stock']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Jumlah <input type="number" name="qty" min="1" value="1" required></label>
            <label>Catatan <textarea name="notes" rows="3"></textarea></label>
            <button class="btn" type="submit">Simpan Pesanan</button>
        </form>
    </article>
    <article class="card">
        <h2 class="section-title">Daftar Produk</h2>
        <?php if ($products === []): ?>
            <p class="empty">Belum ada produk yang dapat dipesan.</p>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <p>
                    <strong><?= esc($product['name']) ?></strong><br>
                    <span class="muted"><?= currency_idr($product['price']) ?> | Cashback <?= currency_idr($product['commission_value']) ?></span>
                </p>
            <?php endforeach; ?>
        <?php endif; ?>
    </article>
</section>

<section class="card" style="margin-top:20px;">
    <h2 class="section-title">Pesanan Saya</h2>
    <p class="muted">Riwayat berikut menunjukkan jumlah belanja, keadaan pesanan, dan keadaan pembayaran Anda.</p>
    <div class="table-wrap">
        <table>
            <tr><th>Nomor</th><th>Total</th><th>Keadaan</th><th>Pembayaran</th></tr>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= esc($order['order_no']) ?></td>
                    <td><?= currency_idr($order['total_amount']) ?></td>
                    <td><?= esc($order['status']) ?></td>
                    <td><?= esc($order['payment_status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
