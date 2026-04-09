<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="grid grid-2">
    <article class="card">
        <h1 class="section-title">Data Diri</h1>
        <p class="muted">Perbarui data kontak, alamat, dan rekening tujuan agar proses pembayaran berjalan lancar.</p>
    </article>
    <form class="card form-grid" method="post" action="/member/profile">
        <?= csrf_field() ?>
        <label>Nama <input type="text" name="name" value="<?= esc($user['name'] ?? '') ?>" required></label>
        <label>Email <input type="email" name="email" value="<?= esc($user['email'] ?? '') ?>" required></label>
        <label>No. HP <input type="text" name="phone" value="<?= esc($user['phone'] ?? '') ?>" required></label>
        <label>Alamat <textarea name="address" rows="3"><?= esc($member['address'] ?? '') ?></textarea></label>
        <label>Bank <input type="text" name="bank_name" value="<?= esc($member['bank_name'] ?? '') ?>"></label>
        <label>Atas Nama Rekening <input type="text" name="bank_account_name" value="<?= esc($member['bank_account_name'] ?? '') ?>"></label>
        <label>No. Rekening <input type="text" name="bank_account_number" value="<?= esc($member['bank_account_number'] ?? '') ?>"></label>
        <label>Password Baru <input type="password" name="password"></label>
        <button class="btn" type="submit">Simpan Perubahan</button>
    </form>
</section>
<?= $this->endSection() ?>
