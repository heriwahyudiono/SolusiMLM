<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="grid grid-3">
    <?php foreach ($stats as $label => $value): ?>
        <article class="card">
            <p class="muted"><?= esc(ucwords(str_replace('_', ' ', $label))) ?></p>
            <h2 style="margin:0;"><?= esc($value) ?></h2>
        </article>
    <?php endforeach; ?>
</section>

<section class="grid grid-2" style="margin-top:20px;">
    <article class="card">
        <p class="muted">Pantau anggota baru dan lihat keadaan akun mereka.</p>
        <h2 class="section-title">Anggota Terbaru</h2>
        <div class="table-wrap">
            <table>
                <tr><th>Kode</th><th>Status</th><th>Saldo</th></tr>
                <?php foreach ($recentMembers as $member): ?>
                    <tr>
                        <td><?= esc($member['member_code']) ?></td>
                        <td><span class="tag"><?= esc($member['activation_status']) ?></span></td>
                        <td><?= currency_idr($member['wallet_balance']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </article>
    <article class="card">
        <p class="muted">Gunakan daftar ini untuk menindaklanjuti pembayaran yang baru masuk.</p>
        <h2 class="section-title">Pembayaran Terbaru</h2>
        <div class="table-wrap">
            <table>
                <tr><th>Ref</th><th>Channel</th><th>Status</th></tr>
                <?php foreach ($recentPayments as $payment): ?>
                    <tr>
                        <td><?= esc($payment['reference_no']) ?></td>
                        <td><?= esc($payment['channel']) ?></td>
                        <td><span class="tag warn"><?= esc($payment['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </article>
</section>

<section class="card" style="margin-top:20px;">
    <p class="muted">Permintaan pencairan terbaru ditampilkan agar mudah dipantau dari satu halaman.</p>
    <h2 class="section-title">Pencairan Terbaru</h2>
    <div class="table-wrap">
        <table>
            <tr><th>ID</th><th>Nominal</th><th>Status</th></tr>
            <?php foreach ($recentWithdraws as $withdraw): ?>
                <tr>
                    <td>#<?= esc($withdraw['id']) ?></td>
                    <td><?= currency_idr($withdraw['amount']) ?></td>
                    <td><span class="tag"><?= esc($withdraw['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
