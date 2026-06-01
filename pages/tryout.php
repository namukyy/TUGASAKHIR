<?php
session_start();
if (!isset($_SESSION["login"])) { header("Location: login.php"); exit; }

$page_title = 'Tryout';
$base_path  = '../';
require_once '../includes/header.php';

$tryout_list = [
  ['judul' => 'Tryout UTBK #1 – Penalaran Umum',   'soal' => 40, 'durasi' => '60 menit', 'peserta' => 1240],
  ['judul' => 'Tryout UTBK #2 – Pengetahuan Umum', 'soal' => 50, 'durasi' => '75 menit', 'peserta' => 987],
  ['judul' => 'Tryout UTBK #3 – Matematika',        'soal' => 30, 'durasi' => '45 menit', 'peserta' => 1102],
  ['judul' => 'Tryout UTBK #4 – Bahasa Indonesia',  'soal' => 40, 'durasi' => '60 menit', 'peserta' => 854],
];
?>

<main>
  <div class="page-header">
    <h1>Tryout Online</h1>
    <p>Latih kemampuanmu dengan soal-soal pilihan ganda dan dapatkan nilai secara otomatis</p>
  </div>

  <div class="section">

    <div class="maintenance-box">
      Fitur Tryout saat ini masih dalam tahap pengembangan dan akan tersedia pada pembaruan berikutnya.
    </div>

    <h2 class="section-title">Pilih Paket Tryout</h2>

    <div class="tryout-grid maintenance">
      <?php foreach ($tryout_list as $t): ?>
      <div class="tryout-card">
        <h3><?= htmlspecialchars($t['judul']) ?></h3>
        <div class="tryout-meta">
          <span>📝 <?= $t['soal'] ?> soal</span>
          <span>⏱ <?= htmlspecialchars($t['durasi']) ?></span>
          <span>👥 <?= number_format($t['peserta']) ?> peserta</span>
        </div>
        <button class="btn-primary" onclick="showToast('🚧 Tryout belum tersedia')">Mulai Tryout</button>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</main>

<div class="toast" id="toast"></div>

<script>
function showToast(pesan) {
  var toast = document.getElementById('toast');
  toast.textContent = pesan;
  toast.classList.add('show');
  setTimeout(function() {
    toast.classList.remove('show');
  }, 3000);
}
</script>

<?php require_once '../includes/footer.php'; ?>
