<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="card">
    <h1 class="section-title">Pesanan Produk</h1>
    <p class="muted">Tinjau pesanan produk dari anggota dan tandai yang sudah dibayar.</p>
    <div class="table-wrap">
        <table>
            <tr><th>Nomor</th><th>Anggota</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= esc($order['order_no']) ?></td>
                    <td><?= esc($order['name']) ?><br><span class="muted"><?= esc($order['member_code']) ?></span></td>
                    <td><?= currency_idr($order['total_amount']) ?></td>
                    <td><span class="tag"><?= esc($order['status']) ?></span></td>
                    <td>
                        <form method="post" action="/admin/orders/<?= esc($order['id']) ?>/mark-paid">
                            <?= csrf_field() ?>
                            <button class="btn" type="submit">Tandai Lunas</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
