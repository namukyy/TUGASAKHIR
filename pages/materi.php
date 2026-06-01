<?php
session_start();
if (!isset($_SESSION["login"])) { header("Location: login.php"); exit; }

$page_title = 'Materi';
$base_path  = '../';
require_once '../includes/header.php';

$materi_list = [
  ['kategori' => 'Matematika',      'judul' => 'Persamaan Kuadrat',      'deskripsi' => 'Membahas akar-akar persamaan kuadrat dan diskriminan.',          'link' => 'persamaan_kuadrat.php'],
  ['kategori' => 'Matematika',      'judul' => 'Statistika Dasar',       'deskripsi' => 'Mean, median, modus, dan ukuran penyebaran data.',               'link' => 'statistika_dasar.php'],
  ['kategori' => 'Bahasa Indo',     'judul' => 'Membaca Pemahaman',      'deskripsi' => 'Strategi memahami teks bacaan dengan cepat dan tepat.',          'link' => 'membaca_pemahaman.php'],
  ['kategori' => 'Bahasa Indo',     'judul' => 'Penalaran Verbal',       'deskripsi' => 'Sinonim, antonim, analogi kata, dan penalaran wacana.',          'link' => null],
  ['kategori' => 'Bahasa Inggris',  'judul' => 'Reading Comprehension',  'deskripsi' => 'Teknik menjawab soal bacaan bahasa Inggris UTBK.',               'link' => null],
  ['kategori' => 'Penalaran Umum',  'judul' => 'Logika Deduktif',        'deskripsi' => 'Silogisme, penalaran induktif, dan pemecahan masalah.',          'link' => null],
];
?>

<main>
  <div class="page-header">
    <h1>Materi UTBK</h1>
    <p>Video &amp; PDF lengkap semua mata pelajaran untuk persiapan UTBK.</p>
  </div>

  <div class="section">
    <h2 class="section-title">Semua Materi</h2>
    <div class="card-grid">
      <?php foreach ($materi_list as $m): ?>
      <div class="card">
        <span class="card-badge"><?= htmlspecialchars($m['kategori']) ?></span>
        <h3><?= htmlspecialchars($m['judul']) ?></h3>
        <p><?= htmlspecialchars($m['deskripsi']) ?></p>
        <?php if ($m['link']): ?>
          <a href="<?= $m['link'] ?>" class="btn-blue">Buka Materi</a>
        <?php else: ?>
          <button class="btn-blue" onclick="showToast('Materi ini segera ditambahkan')">Segera Ditambahkan</button>
        <?php endif; ?>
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
