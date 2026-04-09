<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="grid grid-3">
    <?php
        $metricLabels = [
            'total_members' => 'Jumlah Anggota',
            'active_members' => 'Anggota Aktif',
            'pending_approvals' => 'Menunggu Persetujuan',
            'total_sales' => 'Jumlah Penjualan',
            'total_withdrawals' => 'Jumlah Pencairan',
            'total_wallet_balance' => 'Total Saldo',
        ];
    ?>
    <?php foreach ($metrics as $label => $value): ?>
        <article class="card">
            <p class="muted"><?= esc($metricLabels[$label] ?? ucwords(str_replace('_', ' ', $label))) ?></p>
            <h2 style="margin:0;">
                <?php if (in_array($label, ['total_members', 'active_members', 'pending_approvals'], true)): ?>
                    <?= esc((string) $value) ?>
                <?php else: ?>
                    <?= currency_idr($value) ?>
                <?php endif; ?>
            </h2>
        </article>
    <?php endforeach; ?>
</section>

<section class="grid grid-2" style="margin-top:20px;">
    <article class="card">
        <p class="muted">Daftar pembayaran terbaru memudahkan pemantauan uang yang baru masuk.</p>
        <h2 class="section-title">Pembayaran Terakhir</h2>
        <div class="table-wrap">
            <table>
                <tr><th>Nomor</th><th>Status</th><th>Nominal</th></tr>
                <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><?= esc($payment['reference_no']) ?></td>
                        <td><?= esc($payment['status']) ?></td>
                        <td><?= currency_idr($payment['amount']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </article>
    <article class="card">
        <p class="muted">Pantau permintaan pencairan terakhir agar prosesnya berjalan sesuai urutan.</p>
        <h2 class="section-title">Pencairan Terakhir</h2>
        <div class="table-wrap">
            <table>
                <tr><th>ID</th><th>Status</th><th>Nominal</th></tr>
                <?php foreach ($withdrawals as $withdrawal): ?>
                    <tr>
                        <td>#<?= esc($withdrawal['id']) ?></td>
                        <td><?= esc($withdrawal['status']) ?></td>
                        <td><?= currency_idr($withdrawal['amount']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </article>
</section>

<section class="card" style="margin-top:20px;">
    <h2 class="section-title">Anggota dengan Hasil Tertinggi</h2>
    <p class="muted">Daftar ini membantu pengelola melihat anggota dengan hasil paling tinggi.</p>
    <div class="table-wrap">
        <table>
            <tr><th>Anggota</th><th>Total Hasil</th><th>Saldo</th></tr>
            <?php foreach ($topMembers as $member): ?>
                <tr>
                    <td><?= esc($member['member_code']) ?></td>
                    <td><?= esc($member['total_pairs']) ?></td>
                    <td><?= currency_idr($member['wallet_balance']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
