<?php 
session_start();
include "service/database.php";

$is_submitted = false;
$error_msg    = "";
$nama_lengkap = "";
$email        = "";
$token_akses  = "DKM-";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_lengkap     = trim($_POST['fullname'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($password !== $password_confirm) {
        $error_msg = "Konfirmasi kata sandi tidak cocok. Silakan periksa kembali!";
    } else {
        for ($i = 1; $i <= 3; $i++) {
            $token_akses .= rand(100, 999);
            if ($i < 3) $token_akses .= "-";
        }

        $email_esc = mysqli_real_escape_string($conn, $email);
        $cek_email = mysqli_query($conn, "SELECT email FROM tabel_anggota WHERE email = '$email_esc' LIMIT 1");

        if ($cek_email && mysqli_num_rows($cek_email) > 0) {
            $error_msg = "Alamat email sudah terdaftar. Silakan langsung masuk melalui halaman Login.";
        } else {
            // Pastikan peran 'user' tersedia di tabel_kategori (default id_kategori = 1)
            $q_kat = mysqli_query($conn, "SELECT id_kategori FROM tabel_kategori WHERE LOWER(nama_kategori) = 'user' LIMIT 1");
            if ($q_kat && mysqli_num_rows($q_kat) > 0) {
                $row_kat     = mysqli_fetch_assoc($q_kat);
                $id_kategori = (int) $row_kat['id_kategori'];
            } else {
                $id_kategori = 1;
            }

            $cols_res      = mysqli_query($conn, "SHOW COLUMNS FROM tabel_anggota");
            $existing_cols = [];
            $pass_is_long  = true;
            if ($cols_res) {
                while ($c = mysqli_fetch_assoc($cols_res)) {
                    $existing_cols[] = $c['Field'];
                    if ($c['Field'] === 'password' && preg_match('/varchar\((\d+)\)/i', $c['Type'], $m)) {
                        if ((int)$m[1] < 60) {
                            $pass_is_long = false;
                        }
                    }
                }
            }

            $col_nama    = in_array('nama_lengkap', $existing_cols) ? 'nama_lengkap' : 'nama_anggota';
            $nama_esc    = mysqli_real_escape_string($conn, $nama_lengkap);
            $pass_simpan = $pass_is_long ? password_hash($password, PASSWORD_DEFAULT) : $password;
            $pass_esc    = mysqli_real_escape_string($conn, $pass_simpan);

            $fields = ["id_kategori", $col_nama, "email", "password"];
            $values = [$id_kategori, "'$nama_esc'", "'$email_esc'", "'$pass_esc'"];

            if (in_array('token_akses', $existing_cols)) {
                $fields[] = "token_akses";
                $values[] = "'" . mysqli_real_escape_string($conn, $token_akses) . "'";
            }

            $sql_insert = "INSERT INTO tabel_anggota (" . implode(", ", $fields) . ") VALUES (" . implode(", ", $values) . ")";

            if (mysqli_query($conn, $sql_insert)) {
                $is_submitted = true;
                $_SESSION['user_name']     = $nama_lengkap;
                $_SESSION['user_category'] = 'user';
            } else {
                $error_msg = "Gagal menyimpan data anggota ke basis data: " . mysqli_error($conn);
            }
        }
    }
}

include "Layout/header.php"; 
?>

<main>
  <section class="container" style="padding: 20px 0 60px 0;">
    
    <div class="account-card">
      
      <a href="login.php" class="btn-back">← Kembali ke Login</a>

      <div style="margin-bottom: 24px;">
        <div class="eyebrow">Registrasi Anggota</div>
        <h2 style="color: var(--primary);">Daftar Akun Baru</h2>
        <p style="font-size: 14px; color: var(--muted); margin-top: 4px;">
          Lengkapi data di bawah untuk membuat akun anggota Dewan Kesenian Malang.
        </p>
      </div>

      <?php if (!empty($error_msg)): ?>
        <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 16px; border: 1px solid #f87171;">
          <?= htmlspecialchars($error_msg) ?>
        </div>
      <?php endif; ?>

      <?php if ($is_submitted): ?>
        <div style="background: #dcfce7; color: #166534; padding: 16px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #4ade80;">
          <h3 style="margin-bottom: 8px;">Pendaftaran Berhasil!</h3>
          <p><strong>Nama Lengkap:</strong> <?= htmlspecialchars($nama_lengkap) ?></p>
          <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
          <p><strong>Status Akun:</strong> Anggota Terdaftar (User)</p>
          <p><strong>Hak Akses:</strong> Unduh Gambar Karya Seni, Baca & Unduh Seluruh Arsip PDF Pameran, serta Bagikan Tautan Resmi DKM</p>
          <p><strong>Token Akses Digital:</strong> <code><?= htmlspecialchars($token_akses) ?></code></p>
          <div style="margin-top: 14px;">
            <a href="koleksi.php" class="btn">Jelajahi Katalog Koleksi →</a>
          </div>
        </div>
      <?php endif; ?>

      <form action="daftar.php" method="POST">
        
        <div class="form-group">
          <label for="reg-name">Nama Lengkap <span class="required-star">*</span></label>
          <input 
            type="text" 
            id="reg-name" 
            name="fullname" 
            class="form-input" 
            placeholder="Contoh: Nakita Putri" 
            value="<?= htmlspecialchars($nama_lengkap) ?>"
            required 
          />
        </div>

        <div class="form-group">
          <label for="reg-email">Alamat Email <span class="required-star">*</span></label>
          <input 
            type="email" 
            id="reg-email" 
            name="email" 
            class="form-input" 
            placeholder="nama@email.com" 
            value="<?= htmlspecialchars($email) ?>"
            required 
          />
          <span class="helper-text">Gunakan alamat email aktif.</span>
        </div>

        <div class="form-group">
          <label for="reg-password">Kata Sandi <span class="required-star">*</span></label>
          <input 
            type="password" 
            id="reg-password" 
            name="password" 
            class="form-input" 
            placeholder="Minimal 8 karakter" 
            minlength="8" 
            required 
          />
        </div>

        <div class="form-group">
          <label for="reg-password-confirm">Ulangi Kata Sandi <span class="required-star">*</span></label>
          <input 
            type="password" 
            id="reg-password-confirm" 
            name="password_confirm" 
            class="form-input" 
            placeholder="Ketik ulang kata sandi" 
            minlength="8" 
            required 
          />
        </div>

        <button type="submit" class="btn" style="width: 100%; margin-top: 8px;">Daftar Akun</button>

        <p class="form-footer-text">
          Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </p>

      </form>

    </div>

  </section>
</main>

<?php include "Layout/footer.php"; ?>