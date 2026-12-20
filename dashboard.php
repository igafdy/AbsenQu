<?php
require __DIR__ . '/config/koneksi.php'; require __DIR__ . '/includes/functions.php'; require_login();
$title = 'Dashboard'; $active = 'dashboard';
$totalK = (int)$pdo->query('SELECT COUNT(*) FROM karyawan WHERE status_aktif=1')->fetchColumn();
[$w, $p] = filter_absensi(['tanggal' => date('Y-m-d')]); $hari = hitung_status($pdo, $w, $p);
[$w2, $p2] = filter_absensi(['bulan' => date('n'), 'tahun' => date('Y')]); $bulan = hitung_status($pdo, $w2, $p2);
$belum = max(0, $totalK - array_sum($hari));
$terbaru = data_absensi($pdo, $w, $p);
require __DIR__ . '/includes/header.php';
$ic = ['HADIR'=>['check-circle','success'],'IZIN'=>['envelope-paper','warning'],'SAKIT'=>['heart-pulse','danger'],'WFH'=>['house-door','info']];
?>
<div class="row g-3 mb-3">
  <div class="col-6 col-lg"><div class="stat-card border-primary"><i class="bi bi-people text-primary"></i><div><div class="stat-num"><?= $totalK ?></div><div class="stat-label">Total Karyawan</div></div></div></div>
  <?php foreach ($hari as $s => $n): ?>
  <div class="col-6 col-lg"><div class="stat-card border-<?= $ic[$s][1] ?>"><i class="bi bi-<?= $ic[$s][0] ?> text-<?= $ic[$s][1] ?>"></i><div><div class="stat-num"><?= $n ?></div><div class="stat-label"><?= $s ?> Hari Ini</div></div></div></div>
  <?php endforeach; ?>
</div>
<div class="row g-3">
  <div class="col-lg-5"><div class="card h-100"><div class="card-header">Ringkasan Absensi Bulan <?= bulan_list()[(int)date('n')] . ' ' . date('Y') ?></div>
    <div class="card-body"><canvas id="chart" height="200"></canvas>
      <table class="table table-sm mt-3 mb-0"><?php foreach ($bulan as $s => $n): ?><tr><td><?= badge($s) ?></td><td class="text-end fw-bold"><?= $n ?></td></tr><?php endforeach; ?></table>
      <div class="small text-muted mt-2">Belum diabsen hari ini: <b><?= $belum ?></b> karyawan</div></div></div></div>
  <div class="col-lg-7"><div class="card h-100"><div class="card-header d-flex justify-content-between">Absensi Hari Ini <a href="<?= url('absensi/form.php') ?>" class="btn btn-sm btn-primary">+ Input</a></div>
    <div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>NIK</th><th>Nama</th><th>Status</th><th>Masuk</th><th>Pulang</th></tr></thead><tbody>
    <?php foreach ($terbaru as $r): ?><tr><td><?= e($r['nik']) ?></td><td><?= e($r['nama_lengkap']) ?></td><td><?= badge($r['status']) ?></td><td><?= jam($r['jam_masuk']) ?></td><td><?= jam($r['jam_pulang']) ?></td></tr>
    <?php endforeach; if (!$terbaru): ?><tr><td colspan="5" class="text-center text-muted py-4">Belum ada absensi hari ini.</td></tr><?php endif; ?>
    </tbody></table></div></div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>new Chart(document.getElementById('chart'),{type:'doughnut',data:{labels:<?= json_encode(array_keys($bulan)) ?>,datasets:[{data:<?= json_encode(array_values($bulan)) ?>,backgroundColor:['#198754','#ffc107','#dc3545','#0dcaf0']}]},options:{plugins:{legend:{position:'bottom'}}}});</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
