<?php
session_start();

if (isset($_SESSION['login'])) {
   header("Location: beranda.php");
exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = 'Email dan password tidak boleh kosong.';
    } elseif ($email !== 'siswa@digedu.id' || $password !== 'password123') {
        $error = 'Email atau password salah.';
    } else {
        $_SESSION['login'] = true;
        $_SESSION['nama_user'] = 'Nabil Muhammad Zaqi';
        header("Location: beranda.php");
exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login – DigEdu</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>

<nav class="navbar">
  <a href="../index.php" class="brand">DigEdu <span>UTBK</span></a>
</nav>

<main>
  <div class="login-wrap">
    <div class="login-card">
      <h2>Masuk ke DigEdu</h2>
      <p class="subtitle">Gunakan akun kamu untuk melanjutkan belajar</p>

      <?php if ($error): ?>
      <div class="alert-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="login.php">
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email"
                 placeholder="siswa@digedu.id"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                 required />
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password"
                 placeholder="••••••••" required />
        </div>
        <button type="submit" class="btn-primary">Masuk</button>
      </form>

      <p class="login-footer">
        Belum punya akun? <a href="#">Daftar sekarang</a>
      </p>
    </div>
  </div>
</main>

<footer>
  <p>© 2025 Digital Education for Everyone · Mendukung SDG 4: Pendidikan Berkualitas</p>
</footer>

</body>
</html>
