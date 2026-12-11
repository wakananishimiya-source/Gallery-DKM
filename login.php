<?php
session_start();
include "service/database.php";

$error_msg = "";
$email_val = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email_val = trim($_POST['email'] ?? '');
    $email     = mysqli_real_escape_string($conn, $email_val);
    $password  = trim($_POST['password'] ?? '');

    $sql = "SELECT a.*, kat.nama_kategori 
            FROM tabel_anggota AS a
            INNER JOIN tabel_kategori AS kat ON a.id_kategori = kat.id_kategori
            WHERE a.email = '$email'
            LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password']) || $password === $user['password']) {
            $_SESSION['user_name']     = $user['nama_lengkap'] ?? $user['nama_anggota'] ?? 'Anggota DKM';
            $_SESSION['user_category'] = strtolower(trim($user['nama_kategori']));

            header("Location: koleksi.php");
            exit();
        } else {
            $error_msg = "Kata sandi yang Anda masukkan salah.";
        }
    } else {
        $error_msg = "Email tidak ditemukan. Silakan daftar akun terlebih dahulu.";
    }
}

include "Layout/header.php";
?>

<main>
  <section class="container" style="padding: 20px 0 60px 0;">
    
    <div class="account-card">
      <a href="index.php" class="btn-back">← Kembali ke Beranda</a>

      <div style="margin-bottom: 24px;">
        <div class="eyebrow">Akses Anggota</div>
        <h2 style="color: var(--primary);">Masuk Akun</h2>
        <p style="font-size: 14px; color: var(--muted); margin-top: 4px;">
          Masukkan email dan kata sandi Anda.
        </p>
      </div>

      <?php if (!empty($error_msg)): ?>
        <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 16px; border: 1px solid #f87171;">
          <?= htmlspecialchars($error_msg) ?>
        </div>
      <?php endif; ?>

      <form action="login.php" method="POST">
        <div class="form-group">
          <label for="login-email">Alamat Email <span class="required-star">*</span></label>
          <input 
            type="email" 
            id="login-email" 
            name="email" 
            class="form-input" 
            placeholder="nama@email.com" 
            value="<?= htmlspecialchars($email_val) ?>"
            required 
          />
          <span class="helper-text">Format harus memuat '@' dan nama domain.</span>
        </div>

        <div class="form-group">
          <label for="login-password">Kata Sandi <span class="required-star">*</span></label>
          <input 
            type="password" 
            id="login-password" 
            name="password" 
            class="form-input" 
            placeholder="Masukkan kata sandi" 
            minlength="8" 
            required 
          />
          <span class="helper-text">Minimal 8 karakter.</span>
        </div>

        <button type="submit" class="btn" style="width: 100%; margin-top: 8px;">Masuk</button>
        <p class="form-footer-text">
          Belum punya akun? <a href="daftar.php">Daftar di sini</a>
        </p>
      </form>
    </div>

  </section>
</main>

<?php include "Layout/footer.php"; ?>