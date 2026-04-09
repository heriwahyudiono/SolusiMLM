<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="toolbar">
    <a class="btn secondary" href="/admin/packages">Paket</a>
    <a class="btn secondary" href="/admin/products">Produk</a>
    <a class="btn secondary" href="/admin/reports">Ringkasan</a>
</div>

<section class="grid grid-2">
    <article class="card">
        <h1 class="section-title">Pengaturan Utama</h1>
        <p class="muted">Kelola isi halaman depan, petunjuk pembayaran, dan aturan dasar perhitungan.</p>
        <form class="form-grid" method="post" action="/admin/settings">
            <?= csrf_field() ?>
            <label>Tulisan Kecil di Beranda <input type="text" name="settings[homepage_badge]" value="<?= esc($settingValues['homepage_badge'] ?? '') ?>"></label>
            <label>Judul Beranda <input type="text" name="settings[homepage_headline]" value="<?= esc($settingValues['homepage_headline'] ?? '') ?>"></label>
            <label>Kalimat Penjelas Beranda <textarea name="settings[homepage_subheadline]" rows="3"><?= esc($settingValues['homepage_subheadline'] ?? '') ?></textarea></label>
            <label>WhatsApp Kontak <input type="text" name="settings[contact_whatsapp]" value="<?= esc($settingValues['contact_whatsapp'] ?? '') ?>"></label>
            <label>Petunjuk Transfer <textarea name="settings[manual_payment_instructions]" rows="3"><?= esc($settingValues['manual_payment_instructions'] ?? '') ?></textarea></label>
            <label>Minimum Penarikan <input type="number" name="settings[min_withdraw]" value="<?= esc($settingValues['min_withdraw'] ?? '100000') ?>"></label>
            <label>Jumlah kiri dan kanan untuk satu hitungan <input type="number" name="settings[pair_volume]" value="<?= esc($settingValues['pair_volume'] ?? '100') ?>"></label>
            <label>Uang untuk satu hitungan kiri dan kanan <input type="number" name="settings[pair_bonus]" value="<?= esc($settingValues['pair_bonus'] ?? '25000') ?>"></label>
            <label>Persentase bonus lanjutan <input type="number" name="settings[matching_bonus_percent]" value="<?= esc($settingValues['matching_bonus_percent'] ?? '10') ?>"></label>
            <label>Kode utama Midtrans <input type="text" name="settings[midtrans_server_key]" value="<?= esc($settingValues['midtrans_server_key'] ?? '') ?>"></label>
            <label>Kode aplikasi Midtrans <input type="text" name="settings[midtrans_client_key]" value="<?= esc($settingValues['midtrans_client_key'] ?? '') ?>"></label>
            <button class="btn" type="submit">Simpan Pengaturan Inti</button>
        </form>
    </article>
    <article class="card">
        <h2 class="section-title">Tambah Pengaturan Lain</h2>
        <p class="muted">Gunakan formulir ini bila Anda perlu menambahkan pengaturan tambahan.</p>
        <form class="form-grid" method="post" action="/admin/settings">
            <?= csrf_field() ?>
            <label>Kelompok <input type="text" name="group_name" placeholder="site"></label>
            <label>Nama <input type="text" name="key_name" placeholder="judul_beranda" required></label>
            <label>Nilai <input type="text" name="value" required></label>
            <label>Jenis Nilai
                <select name="type">
                    <option value="string">Teks</option>
                    <option value="number">Angka</option>
                    <option value="json">Data</option>
                </select>
            </label>
            <button class="btn" type="submit">Simpan Pengaturan</button>
        </form>
    </article>
</section>

<section class="card" style="margin-top:20px;">
    <h2 class="section-title">Daftar Pengaturan</h2>
    <div class="table-wrap">
        <table>
            <tr><th>Grup</th><th>Kunci</th><th>Nilai</th><th>Tipe</th></tr>
            <?php foreach ($settings as $setting): ?>
                <tr>
                    <td><?= esc($setting['group_name']) ?></td>
                    <td><?= esc($setting['key_name']) ?></td>
                    <td><?= esc($setting['value']) ?></td>
                    <td><?= esc($setting['type']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>

<section class="card" style="margin-top:20px;">
    <h2 class="section-title">Catatan Perubahan Terbaru</h2>
    <p class="muted">Riwayat ini menampilkan perubahan pengaturan dan kegiatan pengelola yang baru dicatat.</p>
    <div class="table-wrap">
        <table>
            <tr><th>Waktu</th><th>Petugas</th><th>Aksi</th><th>Bagian</th><th>Pesan</th></tr>
            <?php foreach ($auditLogs as $log): ?>
                <tr>
                    <td><?= esc($log['created_at'] ?? '-') ?></td>
                    <td><?= esc($log['actor_name'] ?? '-') ?></td>
                    <td><?= esc($log['action'] ?? '-') ?></td>
                    <td><?= esc($log['target_type'] ?? '-') ?>#<?= esc((string) ($log['target_id'] ?? '-')) ?></td>
                    <td><?= esc($log['message'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
