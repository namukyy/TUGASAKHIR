<?php
session_start();
if (!isset($_SESSION["login"])) { header("Location: login.php"); exit; }

$page_title = 'Forum';
$base_path  = '../';
require_once '../includes/header.php';

$threads = [
  ['judul' => 'Cara menentukan diskriminan persamaan kuadrat?',      'oleh' => 'Maymunah A.',   'balasan' => 12, 'waktu' => '2 jam lalu'],
  ['judul' => 'Tips membaca cepat untuk soal Bahasa Indonesia UTBK', 'oleh' => 'Duta Firmansyah.',   'balasan' => 8,  'waktu' => '5 jam lalu'],
  ['judul' => 'Bagaimana strategi pengerjaan soal penalaran umum?',  'oleh' => 'Ditosaurus.', 'balasan' => 21, 'waktu' => 'Kemarin'],
  ['judul' => 'Rumus cepat statistika untuk UTBK',                   'oleh' => 'Nabila Raka.',  'balasan' => 6,  'waktu' => 'Kemarin'],
  ['judul' => 'Kumpulan soal UTBK Bahasa Inggris 2023',              'oleh' => 'Izaldy zaki.', 'balasan' => 15, 'waktu' => '3 hari lalu'],
];
?>

<main>
  <div class="page-header">
    <h1>Forum Diskusi</h1>
    <p>Tanya jawab, berbagi tips, dan berdiskusi bersama siswa dan pengajar</p>
  </div>

  <!-- Statistik forum -->
  <div class="forum-stats">
    <div class="stat-box">
      <h3>25</h3>
      <p>Topik Diskusi</p>
    </div>
    <div class="stat-box">
      <h3>58</h3>
      <p>Anggota Aktif</p>
    </div>
    <div class="stat-box">
      <h3>137</h3>
      <p>Total Balasan</p>
    </div>
  </div>

  <!-- Kategori -->
  <div class="forum-category">
    <span>📘 Matematika</span>
    <span>📖 Bahasa Indonesia</span>
    <span>🌍 Bahasa Inggris</span>
    <span>🧠 Penalaran Umum</span>
  </div>

  <div class="section">

    <!-- Tombol buat thread dengan notif JS -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
      <h2 class="section-title" style="margin-bottom:0">Diskusi Terbaru</h2>
      <button class="btn-blue" onclick="showToast('Fitur Forum Sedang Dalam Pengembangan!')">
        + Buat Thread
      </button>
    </div>

    <!-- Daftar thread -->
    <div class="forum-list">
      <?php foreach ($threads as $t): ?>
      <div class="forum-item">
        <div>
          <h3><?= htmlspecialchars($t['judul']) ?></h3>
          <p>Oleh <?= htmlspecialchars($t['oleh']) ?></p>
        </div>
        <div class="forum-meta">
          <div><?= $t['balasan'] ?> balasan</div>
          <div><?= htmlspecialchars($t['waktu']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</main>

<!-- Toast notifikasi -->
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
