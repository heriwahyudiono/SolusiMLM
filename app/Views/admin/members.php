<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="card">
    <h1 class="section-title">Daftar Anggota</h1>
    <p class="muted">Halaman ini menampilkan data utama anggota, paket yang dipilih, pengajak, posisi, keadaan akun, dan saldo.</p>
    <div class="table-wrap">
        <table>
            <tr><th>Anggota</th><th>Kontak</th><th>Paket</th><th>Pengajak</th><th>Posisi</th><th>Status</th><th>Saldo</th></tr>
            <?php foreach ($members as $member): ?>
                <tr>
                    <td><a href="/admin/members/<?= esc($member['id']) ?>"><?= esc($member['name']) ?></a><br><span class="muted"><?= esc($member['member_code']) ?></span></td>
                    <td><?= esc($member['email']) ?><br><span class="muted"><?= esc($member['phone']) ?></span></td>
                    <td><?= esc($member['package_name'] ?? '-') ?></td>
                    <td><?= esc($member['sponsor_code'] ?? '-') ?></td>
                    <td><?= esc($member['placement_parent_code'] ?? '-') ?> / <?= esc(strtoupper((string) ($member['placement_side'] ?? '-'))) ?></td>
                    <td><span class="tag"><?= esc($member['activation_status']) ?></span></td>
                    <td><?= currency_idr($member['wallet_balance']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
