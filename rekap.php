<?php
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/functions.php';
require_login();
$title = 'Rekap Absensi';
$active = 'rekap';
$g = $_GET;
[$w, $p] = filter_absensi($g);
$rows = data_absensi($pdo, $w, $p);
$tot = hitung_status($pdo, $w, $p);
$perK = rekap_karyawan($pdo, $w, $p, (int) ($g['karyawan_id'] ?? 0));
require __DIR__ . '/includes/header.php'; ?>
<div class="card mb-3">
    <div class="card-body"><?= filter_form($pdo, $g, 'rekap') ?></div>
</div>
<?= kartu_status($tot) ?>
<div class="card mb-3">
    <div class="card-header">Rekap Jumlah per Karyawan</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Karyawan</th>
                    <th class="text-end">HADIR</th>
                    <th class="text-end">IZIN</th>
                    <th class="text-end">SAKIT</th>
                    <th class="text-end">WFH</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($perK as $r): ?>
                    <tr>
                        <td><?= e($r['nama_lengkap']) ?> <small class="text-muted"><?= e($r['nik']) ?></small></td>
                        <td class="text-end"><?= $r['hadir'] ?></td>
                        <td class="text-end"><?= $r['izin'] ?></td>
                        <td class="text-end"><?= $r['sakit'] ?></td>
                        <td class="text-end"><?= $r['wfh'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="card">
    <div class="card-header">Detail Absensi (<?= count($rows) ?>)</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $i => $r): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= e($r['nik']) ?></td>
                        <td><?= e($r['nama_lengkap']) ?></td>
                        <td><?= tgl($r['tanggal']) ?></td>
                        <td><?= badge($r['status']) ?></td>
                        <td><?= jam($r['jam_masuk']) ?></td>
                        <td><?= jam($r['jam_pulang']) ?></td>
                        <td><?= e($r['keterangan'] ?: '-') ?></td>
                    </tr>
                <?php endforeach;
                if (!$rows): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada data untuk filter ini.</td>
                    </tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>