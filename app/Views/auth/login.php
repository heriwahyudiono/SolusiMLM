<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="grid grid-2">
    <div class="card">
        <span class="badge">Masuk</span>
        <h1 class="section-title">Masuk ke akun Anda</h1>
        <p class="muted">Gunakan email atau nama pengguna yang terdaftar untuk membuka akun Anda.</p>
    </div>
    <form class="card form-grid" method="post" action="/login">
        <?= csrf_field() ?>
        <label>
            Email / Username
            <input type="text" name="identity" value="<?= esc(old('identity')) ?>" required>
        </label>
        <label>
            Password
            <input type="password" name="password" required>
        </label>
        <button class="btn" type="submit">Masuk</button>
        <a class="muted" href="/forgot-password">Lupa password?</a>
    </form>
</section>
<?= $this->endSection() ?>
