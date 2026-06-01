<?php
session_start();
if (!isset($_SESSION["login"])) { header("Location: login.php"); exit; }
$page_title = 'Beranda';
$base_path = '../';
require_once '../includes/header.php';
?>

<main>

<section class="hero">



  <p class="hero-eyebrow">Platform Belajar UTBK</p>

  <h1>Digital Education for Everyone</h1>

  <p>
    Persiapan UTBK lebih mudah, terjangkau, dan dapat
    diakses kapan saja untuk membantu mencapai skor impianmu.
  </p>

  <div class="hero-cta">
    <a href="materi.php" class="btn-primary">Mulai Belajar</a>
<a href="materi.php" class="btn-outline">Lihat Materi</a>
  </div>

</section>

<section class="features">

  <div class="feature-item">
    <h3>📚 Materi UTBK</h3>
    <p>Kumpulan materi yang dapat dipelajari untuk persiapan UTBK.</p>
  </div>

  <div class="feature-item">
    <h3>📝 Tryout Online</h3>
    <p>Latihan soal pilihan ganda yang dapat dikerjakan secara online.</p>
  </div>

  <div class="feature-item">
    <h3>💬 Forum Diskusi</h3>
    <p>Tempat berdiskusi dan bertanya mengenai materi pembelajaran.</p>
  </div>

  <div class="feature-item">
    <h3>📈 Progress Belajar</h3>
    <p>Melihat perkembangan belajar berdasarkan materi dan latihan yang sudah dikerjakan.</p>
  </div>

</section>

</main>

<?php require_once '../includes/footer.php'; ?>