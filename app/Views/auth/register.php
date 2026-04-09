<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="grid grid-2">
    <div class="card">
        <span class="badge">Pendaftaran</span>
        <h1 class="section-title">Buat akun baru</h1>
        <p class="muted">Lengkapi data calon anggota, pilih orang yang mengajak, tentukan posisi, lalu pilih paket.</p>
        <?php if (! empty($paymentInstructions)): ?>
            <div class="flash success" style="margin-top:16px;"><?= esc($paymentInstructions) ?></div>
        <?php endif; ?>
    </div>
    <form class="card form-grid" method="post" action="/register">
        <?= csrf_field() ?>
        <label>Nama Lengkap <input type="text" name="name" value="<?= esc(old('name')) ?>" required></label>
        <label>Username <input type="text" name="username" value="<?= esc(old('username')) ?>" required></label>
        <label>Email <input type="email" name="email" value="<?= esc(old('email')) ?>" required></label>
        <label>No. HP <input type="text" name="phone" value="<?= esc(old('phone')) ?>" required></label>
        <label>Password <input type="password" name="password" required></label>
        <label>Kode Pengajak <input type="text" name="sponsor_code" value="<?= esc(old('sponsor_code', 'SOL-ROOT')) ?>"></label>
        <label>Posisi
            <select name="placement_side" required>
                <option value="left" <?= old('placement_side') === 'left' ? 'selected' : '' ?>>Kiri</option>
                <option value="right" <?= old('placement_side') === 'right' ? 'selected' : '' ?>>Kanan</option>
            </select>
        </label>
        <label>Paket
            <select name="package_id" required>
                <option value="">Pilih paket</option>
                <?php foreach ($packages as $package): ?>
                    <option value="<?= esc($package['id']) ?>" <?= old('package_id') == $package['id'] ? 'selected' : '' ?>>
                        <?= esc($package['name']) ?> - <?= currency_idr($package['price']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <?php if ($packages === []): ?>
            <p class="muted">Paket belum tersedia saat ini.</p>
        <?php endif; ?>
        <label>Cara Bayar
            <select name="payment_channel">
                <option value="manual">Transfer Manual</option>
                <option value="gateway">Pembayaran Online</option>
            </select>
        </label>
        <label>Catatan
            <textarea name="proof_notes" rows="4"><?= esc(old('proof_notes')) ?></textarea>
        </label>
        <button class="btn" type="submit">Daftar</button>
    </form>
</section>
<?= $this->endSection() ?>
