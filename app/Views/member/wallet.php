<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="grid grid-2">
    <article class="card">
        <h1 class="section-title">Saldo Anda</h1>
        <p class="muted">Lihat saldo Anda, cek jumlah yang bisa diambil, lalu ajukan pencairan.</p>
        <p>Saldo saat ini: <strong><?= currency_idr($member['wallet_balance'] ?? 0) ?></strong></p>
        <p>Saldo tersedia: <strong><?= currency_idr($available ?? 0) ?></strong></p>
        <p class="muted">Batas minimum pengambilan: <?= currency_idr($minWithdraw) ?></p>
        <form class="form-grid" method="post" action="/member/withdrawals">
            <?= csrf_field() ?>
            <label>Nominal Penarikan <input type="number" name="amount" min="<?= esc($minWithdraw) ?>" step="1000" required></label>
            <label>Catatan <textarea name="notes" rows="3"></textarea></label>
            <button class="btn" type="submit">Ajukan Pencairan</button>
        </form>
    </article>
    <article class="card">
        <h2 class="section-title">Riwayat Penarikan</h2>
        <p class="muted">Pantau keadaan pengajuan penarikan, biaya, dan jumlah yang diterima.</p>
        <div class="table-wrap">
            <table>
                <tr><th>Nominal</th><th>Biaya</th><th>Diterima</th><th>Status</th></tr>
                <?php foreach ($withdrawals as $withdrawal): ?>
                    <tr>
                        <td><?= currency_idr($withdrawal['amount']) ?></td>
                        <td><?= currency_idr($withdrawal['admin_fee']) ?></td>
                        <td><?= currency_idr($withdrawal['amount_received']) ?></td>
                        <td><?= esc($withdrawal['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </article>
</section>

<section class="card" style="margin-top:20px;">
    <h2 class="section-title">Riwayat Saldo</h2>
    <p class="muted">Setiap perubahan saldo dicatat pada daftar berikut agar mudah diperiksa kembali.</p>
    <div class="table-wrap">
        <table>
            <tr><th>Arah</th><th>Asal</th><th>Nominal</th><th>Saldo Akhir</th><th>Keterangan</th></tr>
            <?php foreach ($walletLedgers as $ledger): ?>
                <tr>
                    <td><?= esc($ledger['direction']) ?></td>
                    <td><?= esc($ledger['source_type']) ?></td>
                    <td><?= currency_idr($ledger['amount']) ?></td>
                    <td><?= currency_idr($ledger['balance_after']) ?></td>
                    <td><?= esc($ledger['description']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
