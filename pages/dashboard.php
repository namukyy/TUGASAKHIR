<?php
$page_title = 'Dashboard';
$base_path  = '../';
require_once '../includes/header.php';

$nama_siswa = 'Nabil Muhammad Zaqi';

$stats = [
  ['num' => 6,  'label' => 'Materi Selesai'],
  ['num' => 3,  'label' => 'Tryout Dikerjakan'],
  ['num' => 82, 'label' => 'Rata-rata Nilai'],
  ['num' => 14, 'label' => 'Hari Belajar'],
];

$progress = [
  ['mata' => 'Matematika',       'persen' => 70],
  ['mata' => 'Bahasa Indonesia', 'persen' => 55],
  ['mata' => 'Bahasa Inggris',   'persen' => 40],
  ['mata' => 'Penalaran Umum',   'persen' => 85],
];

$riwayat = [
  ['nama' => 'Tryout UTBK #1', 'nilai' => 88, 'tanggal' => '28 Mei 2025'],
  ['nama' => 'Tryout UTBK #2', 'nilai' => 76, 'tanggal' => '20 Mei 2025'],
  ['nama' => 'Tryout UTBK #3', 'nilai' => 91, 'tanggal' => '10 Mei 2025'],
];
?>

<main>
  <div class="page-header">
    <h1>Dashboard</h1>
    <p>Selamat datang kembali, <strong><?= htmlspecialchars($nama_siswa) ?></strong>! 👋</p>
  </div>

  <div class="section">

    <!-- Statistik -->
    <div class="stats-grid">
      <?php foreach ($stats as $s): ?>
      <div class="stat-card">
        <div class="stat-num"><?= $s['num'] ?></div>
        <div class="stat-label"><?= htmlspecialchars($s['label']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Progress belajar -->
    <h2 class="section-title">Progress Belajar</h2>
    <?php foreach ($progress as $p): ?>
    <div class="progress-wrap">
      <div class="progress-label">
        <span><?= htmlspecialchars($p['mata']) ?></span>
        <span><?= $p['persen'] ?>%</span>
      </div>
      <div class="progress-bar">
        <div class="progress-fill" style="width:<?= $p['persen'] ?>%"></div>
      </div>
    </div>
    <?php endforeach; ?>

    <!-- Riwayat tryout -->
    <h2 class="section-title" style="margin-top:36px">Riwayat Tryout</h2>
    <table class="tryout-table">
      <thead>
        <tr>
          <th>Nama Tryout</th>
          <th>Nilai</th>
          <th>Tanggal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($riwayat as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['nama']) ?></td>
          <td class="nilai"><?= $r['nilai'] ?></td>
          <td><?= htmlspecialchars($r['tanggal']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <!-- Materi terakhir -->
    <div class="dashboard-card">
      <h2>📚 Materi Terakhir Dipelajari</h2>
      <ul class="activity-list">
        <li>Persamaan Kuadrat – Modul 3</li>
        <li>Statistika Dasar – Modul 1</li>
        <li>Membaca Pemahaman – Modul 2</li>
      </ul>
    </div>

    <!-- Target belajar -->
    <div class="dashboard-card">
      <h2>🎯 Target Belajar Minggu Ini</h2>
      <p style="margin-bottom:10px">Target penyelesaian materi: 8 Modul</p>
      <div class="progress-bar">
        <div class="progress-fill" style="width:75%"></div>
      </div>
      <p style="margin-top:10px; font-size:13px; color:var(--abu-teks)">6 dari 8 modul selesai</p>
    </div>

    <!-- Pengumuman -->
    <div class="dashboard-card">
      <h2>📢 Pengumuman</h2>
      <p>Fitur Tryout dan Forum masih dalam tahap pengembangan. Pembaruan berikutnya akan menambahkan fitur diskusi dan pengerjaan tryout secara langsung.</p>
    </div>

  </div>
</main>

<?php require_once '../includes/footer.php'; ?>
