<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="card">
    <h1 class="section-title">Permintaan Pencairan</h1>
    <p class="muted">Tinjau jumlah, biaya, dan catatan anggota sebelum menetapkan hasil pencairan.</p>
    <div class="table-wrap">
        <table>
            <tr><th>Anggota</th><th>Nominal</th><th>Status</th><th>Catatan</th><th>Proses</th></tr>
            <?php foreach ($withdrawals as $withdrawal): ?>
                <tr>
                    <td><?= esc($withdrawal['name']) ?><br><span class="muted"><?= esc($withdrawal['member_code']) ?></span></td>
                    <td><?= currency_idr($withdrawal['amount']) ?></td>
                    <td><span class="tag"><?= esc($withdrawal['status']) ?></span></td>
                    <td><?= esc($withdrawal['notes'] ?? '-') ?></td>
                    <td>
                        <form class="form-grid" method="post" action="/admin/withdrawals/<?= esc($withdrawal['id']) ?>/process">
                            <?= csrf_field() ?>
                            <select name="status">
                                <option value="paid">Dibayar</option>
                                <option value="rejected">Ditolak</option>
                            </select>
                            <input type="number" name="admin_fee" placeholder="Biaya admin" min="0" step="500">
                            <input type="text" name="notes" placeholder="Catatan petugas">
                            <button class="btn warn" type="submit">Proses</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
