<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<?php if ($member === null): ?>
    <section class="card"><p class="empty">Member tidak ditemukan.</p></section>
    <?= $this->endSection() ?>
    <?php return; ?>
<?php endif; ?>
<div class="toolbar">
    <a class="btn secondary" href="/admin/members">Kembali ke daftar anggota</a>
</div>

<section class="grid grid-2">
    <article class="card">
        <h1 class="section-title"><?= esc($member['name'] ?? '-') ?></h1>
        <p class="muted">Ringkasan data pribadi, posisi tim, dan rekening tujuan.</p>
        <p><?= esc($member['member_code'] ?? '-') ?> | <?= esc($member['package_name'] ?? '-') ?></p>
        <p class="muted"><?= esc($member['email'] ?? '-') ?> | <?= esc($member['phone'] ?? '-') ?></p>
        <p class="muted"><?= esc($member['address'] ?? '-') ?></p>
        <p>Pengajak: <strong><?= esc($member['sponsor_code'] ?? '-') ?></strong></p>
        <p>Posisi di atas: <strong><?= esc($member['placement_parent_code'] ?? '-') ?></strong> / <?= esc(strtoupper((string) ($member['placement_side'] ?? '-'))) ?></p>
        <p>Saldo: <strong><?= currency_idr($member['wallet_balance'] ?? 0) ?></strong></p>
        <p>Rekening tujuan: <strong><?= esc($member['bank_name'] ?? '-') ?> / <?= esc($member['bank_account_number'] ?? '-') ?></strong></p>
    </article>
    <article class="card">
        <h2 class="section-title">Ubah Status Akun</h2>
        <p class="muted">Gunakan formulir ini untuk menyesuaikan keadaan akun.</p>
        <form class="form-grid" method="post" action="/admin/members/<?= esc($member['id'] ?? 0) ?>/status">
            <?= csrf_field() ?>
            <label>
                Status Akun
                <select name="activation_status">
                    <option value="pending" <?= ($member['activation_status'] ?? '') === 'pending' ? 'selected' : '' ?>>Menunggu</option>
                    <option value="active" <?= ($member['activation_status'] ?? '') === 'active' ? 'selected' : '' ?>>Aktif</option>
                    <option value="suspended" <?= ($member['activation_status'] ?? '') === 'suspended' ? 'selected' : '' ?>>Ditangguhkan</option>
                </select>
            </label>
            <button class="btn" type="submit">Simpan Status</button>
        </form>
    </article>
</section>

<section class="grid grid-2" style="margin-top:20px;">
    <article class="card">
        <h2 class="section-title">Urutan Orang di Atas</h2>
        <?php if ($placementLineage === []): ?>
            <p class="empty">Anggota ini berada di posisi paling atas.</p>
        <?php else: ?>
            <?php foreach ($placementLineage as $node): ?>
                <p><?= esc($node['member_code']) ?> <span class="muted">(<?= esc($node['activation_status']) ?>)</span></p>
            <?php endforeach; ?>
        <?php endif; ?>
    </article>
    <article class="card">
        <h2 class="section-title">Riwayat Pembayaran dan Belanja</h2>
        <p class="muted">Ringkasan ini menampilkan jumlah pembayaran, penarikan, dan pesanan pada akun ini.</p>
        <p class="muted">Pembayaran: <?= count($payments) ?> | Penarikan: <?= count($withdrawals) ?> | Pesanan: <?= count($orders) ?></p>
        <?php foreach ($payments as $payment): ?>
            <p><?= esc($payment['reference_no']) ?> <span class="muted">(<?= esc($payment['status']) ?>)</span></p>
        <?php endforeach; ?>
    </article>
</section>

<section class="grid grid-2" style="margin-top:20px;">
    <article class="card">
        <h2 class="section-title">Orang yang Diajak Langsung</h2>
        <?php if ($downlines === []): ?>
            <p class="empty">Belum ada orang yang diajak langsung.</p>
        <?php else: ?>
            <?php foreach ($downlines as $downline): ?>
                <p><?= esc($downline['member_code']) ?> <span class="muted">(<?= esc($downline['activation_status']) ?>)</span></p>
            <?php endforeach; ?>
        <?php endif; ?>
    </article>
    <article class="card">
        <h2 class="section-title">Riwayat Saldo</h2>
        <?php if ($wallets === []): ?>
            <p class="empty">Belum ada catatan saldo.</p>
        <?php else: ?>
            <?php foreach ($wallets as $wallet): ?>
                <p><?= esc($wallet['description']) ?><br><span class="muted"><?= currency_idr($wallet['amount']) ?></span></p>
            <?php endforeach; ?>
        <?php endif; ?>
    </article>
</section>
<?= $this->endSection() ?>
