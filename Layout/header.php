<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user_kat  = strtolower(trim($_SESSION['user_category'] ?? ''));
$user_nama = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>DKM - Dewan Kesenian Malang</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <header>
    <div class="container nav">
      <a href="index.php" class="logo">DKM</a>

      <nav class="nav-links">
        <li><a href="index.php">Beranda</a></li>
        <li><a href="koleksi.php">Katalog Koleksi</a></li>
        <li><a href="tentang.php">Tentang</a></li>
      </nav>

      <div style="display: flex; align-items: center; gap: 10px;">
        <?php if (!empty($user_kat)): ?>
          <span style="background: #e0f2fe; color: #0369a1; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; border: 1px solid #bae6fd; display: inline-flex; align-items: center; gap: 4px;">
            👤 <?= htmlspecialchars($user_nama) ?> (<?= $user_kat === 'admin' ? 'Admin' : 'User' ?>)
          </span>
          <a href="logout.php" style="background: #ffe4e6; color: #e11d48; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; border: 1px solid #fecdd3; text-decoration: none; display: inline-block;">
            Logout
          </a>
        <?php else: ?>
          <a href="login.php" class="btn">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </header>