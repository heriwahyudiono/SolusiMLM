<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="grid grid-3">
    <article class="card">
        <h2 class="section-title">Posisi Anda</h2>
        <p><?= esc($member['member_code'] ?? '-') ?></p>
        <p class="muted">Halaman ini menampilkan posisi Anda serta hubungan dengan orang di atas dan di bawah Anda.</p>
    </article>
    <article class="card">
        <h2 class="section-title">Kaki Kiri</h2>
        <p><?= esc($left['member_code'] ?? 'Kosong') ?></p>
    </article>
    <article class="card">
        <h2 class="section-title">Kaki Kanan</h2>
        <p><?= esc($right['member_code'] ?? 'Kosong') ?></p>
    </article>
</section>

<section class="card" style="margin-top:20px;">
    <h2 class="section-title">Urutan Orang di Atas Anda</h2>
    <?php if ($lineage === []): ?>
        <p class="empty">Anda berada di posisi paling atas.</p>
    <?php else: ?>
        <div class="actions">
            <?php foreach ($lineage as $node): ?>
                <span class="tag"><?= esc($node['member_code']) ?></span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="card" style="margin-top:20px;">
    <h2 class="section-title">Orang yang Anda Ajak Langsung</h2>
    <div class="table-wrap">
        <table>
            <tr><th>Kode</th><th>Posisi</th><th>Status</th></tr>
            <?php foreach ($direct as $child): ?>
                <tr>
                    <td><?= esc($child['member_code']) ?></td>
                    <td><?= esc($child['placement_side'] ?: '-') ?></td>
                    <td><?= esc($child['activation_status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
