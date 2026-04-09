<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="grid grid-2">
    <article class="card">
        <h1 class="section-title">Kelola Akun Pengelola</h1>
        <p class="muted">Tambahkan akun pengelola baru dan atur apakah akun tersebut bisa digunakan.</p>
        <form class="form-grid" method="post" action="/admin/users">
            <?= csrf_field() ?>
            <label>Nama <input type="text" name="name" required></label>
            <label>Username <input type="text" name="username" required></label>
            <label>Email <input type="email" name="email" required></label>
            <label>No. HP <input type="text" name="phone"></label>
            <label>Password <input type="password" name="password" minlength="6" required></label>
            <button class="btn" type="submit">Tambah Pengelola</button>
        </form>
    </article>
    <article class="card">
        <h2 class="section-title">Daftar Pengelola</h2>
        <p class="muted">Akun utama selalu aktif, sedangkan akun lain dapat diaktifkan atau dinonaktifkan dari tabel ini.</p>
        <div class="table-wrap">
            <table>
                <tr><th>Nama</th><th>Peran</th><th>Status</th><th>Aksi</th></tr>
                <?php foreach ($admins as $admin): ?>
                    <tr>
                        <td><?= esc($admin['name']) ?><br><span class="muted"><?= esc($admin['email']) ?></span></td>
                        <td><?= esc($admin['role']) ?></td>
                        <td><span class="tag"><?= $admin['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                        <td>
                            <?php if ($admin['role'] !== 'super_admin'): ?>
                                <form method="post" action="/admin/users/<?= esc($admin['id']) ?>/toggle">
                                    <?= csrf_field() ?>
                                    <button class="btn secondary" type="submit"><?= $admin['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                                </form>
                            <?php else: ?>
                                <span class="muted">Selalu aktif</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </article>
</section>
<?= $this->endSection() ?>
