<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="card">
    <h1 class="section-title">Riwayat Pembayaran</h1>
    <?php if (! empty($manualPaymentInstructions)): ?>
        <p class="muted"><?= esc($manualPaymentInstructions) ?></p>
    <?php endif; ?>
    <p class="muted">Pantau status pembayaran Anda, unggah bukti transfer bila diperlukan, dan baca catatan verifikasi dari admin pada tabel berikut.</p>
    <div class="table-wrap">
        <table>
            <tr><th>Nomor</th><th>Cara Bayar</th><th>Nominal</th><th>Status</th><th>Layanan</th><th>Bukti</th><th>Catatan</th></tr>
            <?php foreach ($payments as $payment): ?>
                <tr>
                    <td><?= esc($payment['reference_no']) ?></td>
                    <td><?= esc($payment['channel']) ?></td>
                    <td><?= currency_idr($payment['amount']) ?></td>
                    <td><?= esc($payment['status']) ?></td>
                    <td><?= esc($payment['provider'] ?: '-') ?><br><span class="muted"><?= esc($payment['provider_status'] ?: '-') ?></span></td>
                    <td>
                        <?php if (! empty($payment['proof_path'])): ?>
                            <a class="btn secondary" href="/payments/<?= esc($payment['id']) ?>/proof">Unduh</a>
                        <?php endif; ?>
                        <form class="form-grid" style="margin-top:10px;" method="post" enctype="multipart/form-data" action="/member/payments/<?= esc($payment['id']) ?>/proof">
                            <?= csrf_field() ?>
                            <input type="file" name="proof_file" accept=".jpg,.jpeg,.png,.pdf">
                            <input type="text" name="proof_notes" value="<?= esc($payment['proof_notes']) ?>" placeholder="Catatan pembayaran">
                            <button class="btn warn" type="submit" <?= $payment['status'] === 'approved' ? 'disabled' : '' ?>>Unggah Bukti</button>
                        </form>
                    </td>
                    <td>
                        <?= esc($payment['proof_notes']) ?>
                        <?php if (! empty($payment['admin_notes'])): ?>
                            <div class="muted" style="margin-top:8px;">Petugas: <?= esc($payment['admin_notes']) ?></div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
