<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="grid grid-2">
    <article class="card">
        <span class="badge">Reset Password</span>
        <h1 class="section-title">Tetapkan password baru</h1>
        <?php if (! $valid): ?>
            <p class="empty">Token reset tidak valid atau sudah kedaluwarsa.</p>
        <?php else: ?>
            <p class="muted">Masukkan password baru minimal 6 karakter, lalu konfirmasi pada kolom berikutnya.</p>
        <?php endif; ?>
    </article>
    <form class="card form-grid" method="post" action="/reset-password/<?= esc($token) ?>">
        <?= csrf_field() ?>
        <label>Password Baru
            <input type="password" name="password" minlength="6" required <?= $valid ? '' : 'disabled' ?>>
        </label>
        <label>Konfirmasi Password
            <input type="password" name="password_confirmation" minlength="6" required <?= $valid ? '' : 'disabled' ?>>
        </label>
        <button class="btn" type="submit" <?= $valid ? '' : 'disabled' ?>>Perbarui Password</button>
    </form>
</section>
<?= $this->endSection() ?>
