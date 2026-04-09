<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="grid grid-3">
    <article class="card">
        <p class="muted">Kode Anggota</p>
        <h2 style="margin:0;"><?= esc($member['member_code'] ?? '-') ?></h2>
    </article>
    <article class="card">
        <p class="muted">Status Akun</p>
        <h2 style="margin:0;"><?= esc($member['activation_status'] ?? '-') ?></h2>
    </article>
    <article class="card">
        <p class="muted">Saldo</p>
        <h2 style="margin:0;"><?= currency_idr($member['wallet_balance'] ?? 0) ?></h2>
    </article>
</section>

<section class="grid grid-2" style="margin-top:20px;">
    <article class="card">
        <h2 class="section-title">Paket Anda</h2>
        <p class="muted">Ringkasan paket, jumlah orang yang Anda ajak langsung, dan jumlah pesanan pada akun Anda.</p>
        <p><?= esc($package['name'] ?? 'Belum aktif') ?></p>
        <p class="muted">Orang yang diajak langsung: <?= count($downlines) ?> orang</p>
        <p class="muted">Total pesanan: <?= esc($orderCount) ?></p>
    </article>
    <article class="card">
        <h2 class="section-title">Perkembangan Tim</h2>
        <p class="muted">Lihat perkembangan bagian kiri dan kanan dari tim Anda.</p>
        <p>Bagian kiri: <strong><?= esc($member['left_volume'] ?? 0) ?></strong></p>
        <p>Bagian kanan: <strong><?= esc($member['right_volume'] ?? 0) ?></strong></p>
        <p>Pertemuan kiri dan kanan: <strong><?= esc($member['total_pairs'] ?? 0) ?></strong></p>
    </article>
</section>

<section class="grid grid-3" style="margin-top:20px;">
    <article class="card">
        <h2 class="section-title">Catatan Saldo Terbaru</h2>
        <?php if ($recentWallets === []): ?>
            <p class="empty">Belum ada catatan saldo terbaru.</p>
        <?php else: ?>
            <?php foreach ($recentWallets as $ledger): ?>
                <p><?= esc($ledger['description']) ?><br><span class="muted"><?= currency_idr($ledger['amount']) ?></span></p>
            <?php endforeach; ?>
        <?php endif; ?>
    </article>
    <article class="card">
        <h2 class="section-title">Pembayaran Terbaru</h2>
        <?php if ($recentPayments === []): ?>
            <p class="empty">Belum ada pembayaran yang tercatat.</p>
        <?php else: ?>
            <?php foreach ($recentPayments as $payment): ?>
                <p><?= esc($payment['reference_no']) ?><br><span class="muted"><?= esc($payment['status']) ?></span></p>
            <?php endforeach; ?>
        <?php endif; ?>
    </article>
    <article class="card">
        <h2 class="section-title">Penarikan Terbaru</h2>
        <?php if ($recentWithdraws === []): ?>
            <p class="empty">Belum ada pengajuan penarikan.</p>
        <?php else: ?>
            <?php foreach ($recentWithdraws as $withdraw): ?>
                <p>#<?= esc($withdraw['id']) ?><br><span class="muted"><?= esc($withdraw['status']) ?> - <?= currency_idr($withdraw['amount']) ?></span></p>
            <?php endforeach; ?>
        <?php endif; ?>
    </article>
</section>
<?= $this->endSection() ?>
