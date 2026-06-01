<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$nama_user = $_SESSION['nama_user'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' – DigEdu' : 'DigEdu – Platform Belajar UTBK' ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= $base_path ?? '' ?>assets/css/style.css" />
</head>
<body>

<nav class="navbar">
  <a href="<?= $base_path ?? '' ?>pages/dashboard.php" class="brand">
    DigEdu <span>beta</span>
  </a>
  <div class="nav-links">
    <div class="nav-links">

    <a href="<?= $base_path ?? '' ?>index.php"
       class="<?= $current_page === 'index' ? 'active' : '' ?>">
       Beranda
    </a>

    <a href="<?= $base_path ?? '' ?>pages/dashboard.php"
       class="<?= $current_page === 'dashboard' ? 'active' : '' ?>">
       Dashboard
    </a>

    <a href="<?= $base_path ?? '' ?>pages/materi.php"
       class="<?= $current_page === 'materi' ? 'active' : '' ?>">
       Materi
    </a>

    <a href="<?= $base_path ?? '' ?>pages/tryout.php"
       class="<?= $current_page === 'tryout' ? 'active' : '' ?>">
       Tryout
    </a>

    <a href="<?= $base_path ?? '' ?>pages/forum.php"
       class="<?= $current_page === 'forum' ? 'active' : '' ?>">
       Forum
    </a>
    <?php if ($nama_user): ?>
      <span class="nav-user">👋 <?= htmlspecialchars($nama_user) ?></span>
    <?php endif; ?>
    <a href="<?= $base_path ?? '' ?>pages/logout.php" class="btn-logout">Logout</a>
  </div>
</nav>
