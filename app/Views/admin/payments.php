<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="card">
    <h1 class="section-title">Pemeriksaan Pembayaran</h1>
    <p class="muted">Gunakan halaman ini untuk memeriksa pembayaran, melihat bukti transfer, dan menyimpan catatan petugas.</p>
    <div class="table-wrap">
        <table>
            <tr><th>Nomor</th><th>Anggota</th><th>Paket</th><th>Cara Bayar</th><th>Nominal</th><th>Status</th><th>Layanan</th><th>Bukti</th><th>Aksi</th></tr>
            <?php foreach ($payments as $payment): ?>
                <tr>
                    <td><?= esc($payment['reference_no']) ?></td>
                    <td><?= esc($payment['name']) ?><br><span class="muted"><?= esc($payment['member_code']) ?></span></td>
                    <td><?= esc($payment['package_name']) ?></td>
                    <td><?= esc($payment['channel']) ?></td>
                    <td><?= currency_idr($payment['amount']) ?></td>
                    <td><span class="tag warn"><?= esc($payment['status']) ?></span></td>
                    <td><?= esc($payment['provider'] ?: '-') ?><br><span class="muted"><?= esc($payment['provider_status'] ?: '-') ?></span></td>
                    <td>
                        <?php if (! empty($payment['proof_path'])): ?>
                            <a class="btn secondary" href="/payments/<?= esc($payment['id']) ?>/proof">Lihat</a>
                        <?php else: ?>
                            <span class="muted">Belum ada</span>
                        <?php endif; ?>
                        <?php if (! empty($payment['proof_notes'])): ?>
                            <div class="muted" style="margin-top:8px;"><?= esc($payment['proof_notes']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="actions">
                            <form method="post" action="/admin/payments/<?= esc($payment['id']) ?>/approve"><?= csrf_field() ?><button class="btn" type="submit" <?= $payment['status'] === 'approved' ? 'disabled' : '' ?>>Setujui</button></form>
                            <form method="post" action="/admin/payments/<?= esc($payment['id']) ?>/reject"><?= csrf_field() ?><button class="btn danger" type="submit" <?= $payment['status'] === 'approved' ? 'disabled' : '' ?>>Tolak</button></form>
                        </div>
                        <form class="form-grid" style="margin-top:10px;" method="post" action="/admin/payments/<?= esc($payment['id']) ?>/notes">
                            <?= csrf_field() ?>
                            <input type="text" name="admin_notes" value="<?= esc($payment['admin_notes'] ?? '') ?>" placeholder="Catatan petugas">
                            <button class="btn secondary" type="submit">Simpan Catatan</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
