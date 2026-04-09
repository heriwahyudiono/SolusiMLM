<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="grid grid-2">
    <article class="card">
        <span class="badge">Pemulihan Akses</span>
        <h1 class="section-title">Minta tautan reset password</h1>
        <p class="muted">Masukkan email akun yang terdaftar. Sistem akan menampilkan tautan reset yang dapat digunakan untuk membuat password baru.</p>
        <?php if (session()->getFlashdata('reset_link')): ?>
            <p><a class="btn secondary" href="<?= esc(session()->getFlashdata('reset_link')) ?>">Buka Link Reset</a></p>
            <p class="muted"><?= esc(session()->getFlashdata('reset_link')) ?></p>
        <?php endif; ?>
    </article>
    <form class="card form-grid" method="post" action="/forgot-password">
        <?= csrf_field() ?>
        <label>Email
            <input type="email" name="email" value="<?= esc(old('email')) ?>" required>
        </label>
        <button class="btn" type="submit">Buat Tautan Reset</button>
    </form>
</section>
<?= $this->endSection() ?>
