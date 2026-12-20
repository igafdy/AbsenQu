<?php
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/functions.php';
require_login();
$g = $_GET;
[$w, $p] = filter_absensi($g);
$rows = data_absensi($pdo, $w, $p);
$tot = hitung_status($pdo, $w, $p);
$perK = rekap_karyawan($pdo, $w, $p, (int) ($g['karyawan_id'] ?? 0));
if (($g['export'] ?? '') === 'excel') {
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename=laporan-absensi-' . date('Ymd') . '.xls');
    echo "\xEF\xBB\xBF<table border='1'><tr><td colspan='8'><b>LAPORAN ABSENSI KARYAWAN BAKESBANGPOL DKI JAKARTA</b></td></tr>";
    echo "<tr><td colspan='8'>HADIR: {$tot['HADIR']} | IZIN: {$tot['IZIN']} | SAKIT: {$tot['SAKIT']} | WFH: {$tot['WFH']}</td></tr>";
    echo '<tr><th>No</th><th>NIK</th><th>Nama</th><th>Tanggal</th><th>Status</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Keterangan</th></tr>';
    foreach ($rows as $i => $r)
        echo '<tr><td>' . ($i + 1) . '</td><td style="mso-number-format:\'\@\'">' . e($r['nik']) . '</td><td>' . e($r['nama_lengkap']) . '</td><td>' . tgl($r['tanggal']) . '</td><td>' . e($r['status']) . '</td><td>' . jam($r['jam_masuk']) . '</td><td>' . jam($r['jam_pulang']) . '</td><td>' . e($r['keterangan']) . '</td></tr>';
    echo '</table>';
    exit;
}
$title = 'Laporan Absensi';
$active = 'laporan';
require __DIR__ . '/includes/header.php'; ?>
<div class="card mb-3 no-print">
    <div class="card-body"><?= filter_form($pdo, $g, 'laporan') ?></div>
</div>
<div class="print-kop">
    <h4 class="mb-0">LAPORAN ABSENSI KARYAWAN</h4>
    <div>Badan Kesatuan Bangsa dan Politik Provinsi DKI Jakarta</div><small>Dicetak: <?= date('d-m-Y H:i') ?></small>
    <hr>
</div>
<?= kartu_status($tot) ?>
<div class="card mb-3">
    <div class="card-header">Rekap per Karyawan</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead>
                <tr>
                    <th>Karyawan</th>
                    <th class="text-end">Hadir</th>
                    <th class="text-end">Izin</th>
                    <th class="text-end">Sakit</th>
                    <th class="text-end">WFH</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($perK as $r): ?>
                    <tr>
                        <td><?= e($r['nama_lengkap']) ?></td>
                        <td class="text-end"><?= $r['hadir'] ?></td>
                        <td class="text-end"><?= $r['izin'] ?></td>
                        <td class="text-end"><?= $r['sakit'] ?></td>
                        <td class="text-end"><?= $r['wfh'] ?></td>
                    </tr><?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="card">
    <div class="card-header">Detail Absensi</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Masuk</th>
                    <th>Pulang</th>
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
                        <td colspan="8" class="text-center text-muted py-3">Tidak ada data.</td>
                    </tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>