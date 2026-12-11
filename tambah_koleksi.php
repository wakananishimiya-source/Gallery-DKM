<?php
session_start();

$user_kat = strtolower(trim($_SESSION['user_category'] ?? ''));

if (empty($user_kat)) {
    header("Location: login.php");
    exit();
}
if ($user_kat !== 'admin') {
    header("Location: koleksi.php?error=akses_ditolak");
    exit();
}

include "service/database.php";

$success_msg = "";
$error_msg   = "";
$edit_mode   = false;
$edit_id     = 0;

// Jenis data: 'karya' (Karya Seni) atau 'arsip' (Arsip Pameran PDF)
$jenis_data       = $_POST['jenis_data'] ?? ($_GET['jenis'] ?? 'karya');
$nomor_inventaris = "";
$judul_karya      = "";
$nama_seniman     = "";
$kategori_kode    = "";
$tahun_pembuatan  = 2026;
$jumlah_halaman   = "";
$deskripsi        = "";
$gambar_lama      = "";
$pdf_lama         = "";

// Cek mode Edit berdasarkan id_koleksi tunggal
if (isset($_GET['edit_id']) || isset($_POST['edit_id'])) {
    $edit_id = (int) ($_GET['edit_id'] ?? $_POST['edit_id']);
    $q_edit = mysqli_query($conn, "SELECT * FROM tabel_koleksi WHERE id_koleksi = $edit_id LIMIT 1");
    if ($q_edit && mysqli_num_rows($q_edit) > 0) {
        $edit_mode        = true;
        $row_edit         = mysqli_fetch_assoc($q_edit);
        $jenis_data       = $row_edit['jenis_data'];
        $nomor_inventaris = $row_edit['nomor_inventaris'] ?? '';
        $judul_karya      = $row_edit['judul_karya'];
        $nama_seniman     = preg_replace('/^Oleh\s+/i', '', $row_edit['nama_seniman']);
        $kategori_kode    = $row_edit['kategori_kode'];
        $tahun_pembuatan  = (int) $row_edit['tahun_pembuatan'];
        $jumlah_halaman   = $row_edit['jumlah_halaman'] ?? '';
        $deskripsi        = $row_edit['deskripsi'] ?? '';
        $gambar_lama      = $row_edit['gambar'] ?? '';
        $pdf_lama         = $row_edit['file_pdf'] ?? '';
    }
}

// Proses Simpan Data (Tambah / Edit)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $jenis_data       = ($_POST['jenis_data'] ?? 'karya') === 'arsip' ? 'arsip' : 'karya';
    $nomor_inventaris = trim($_POST['nomor_inventaris'] ?? '');
    $judul_karya      = trim($_POST['judul_karya'] ?? '');
    $nama_seniman     = $jenis_data === 'arsip' ? 'Dewan Kesenian Malang' : trim($_POST['nama_seniman'] ?? '');
    $kategori_kode    = $jenis_data === 'arsip' ? 'ARSIP' : trim($_POST['kategori_kode'] ?? '');
    $tahun_pembuatan  = (int) ($_POST['tahun_pembuatan'] ?? 0);
    $jumlah_halaman   = $jenis_data === 'arsip' ? (int) ($_POST['jumlah_halaman'] ?? 0) : 0;
    $deskripsi        = trim($_POST['deskripsi'] ?? '');

    $path_gambar_final = $gambar_lama;
    $path_pdf_final    = $pdf_lama;

    // 1. Proses Unggah Gambar (Foto Karya atau Poster Sampul Arsip)
    if (!empty($_FILES['gambar']['name'])) {
        $file_name   = $_FILES['gambar']['name'];
        $file_tmp    = $_FILES['gambar']['tmp_name'];
        $file_size   = $_FILES['gambar']['size'];
        $ext         = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $allowed_ext)) {
            $error_msg = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
        } elseif ($file_size > 5 * 1024 * 1024) {
            $error_msg = "Ukuran gambar maksimal 5 MB.";
        } else {
            if (!is_dir("Images")) {
                mkdir("Images", 0755, true);
            }
            $clean_name  = preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($file_name, PATHINFO_FILENAME));
            $target_path = "Images/" . time() . "_" . $clean_name . "." . $ext;

            if (move_uploaded_file($file_tmp, $target_path)) {
                $aset_bawaan = [
                    'Images/harmoni warna.jpg',
                    'Images/cerita brawijaya.jpg',
                    'Images/lukissan bromo.jpg',
                    'Images/artwork-1398921359.jpg',
                    'Images/20240902160625img-20240901-141519-8270.webp',
                    'Images/workshop seni.jpeg',
                    'Images/diskusi seni.jpg'
                ];
                if ($edit_mode && !empty($gambar_lama) && !in_array($gambar_lama, $aset_bawaan) && file_exists($gambar_lama)) {
                    unlink($gambar_lama);
                }
                $path_gambar_final = $target_path;
            } else {
                $error_msg = "Gagal mengunggah gambar ke folder Images/.";
            }
        }
    } elseif (!$edit_mode && $jenis_data === 'karya') {
        $error_msg = "Silakan pilih berkas foto karya terlebih dahulu.";
    } elseif (!$edit_mode && $jenis_data === 'arsip') {
        $path_gambar_final = "Images/diskusi seni.jpg";
    }

    // 2. Proses Unggah Dokumen PDF (Khusus Arsip Pameran)
    if (empty($error_msg) && $jenis_data === 'arsip') {
        if (!empty($_FILES['file_pdf']['name'])) {
            $pdf_name = $_FILES['file_pdf']['name'];
            $pdf_tmp  = $_FILES['file_pdf']['tmp_name'];
            $pdf_size = $_FILES['file_pdf']['size'];
            $pdf_ext  = strtolower(pathinfo($pdf_name, PATHINFO_EXTENSION));

            if ($pdf_ext !== 'pdf') {
                $error_msg = "Berkas arsip pameran harus berformat PDF (.pdf).";
            } elseif ($pdf_size > 20 * 1024 * 1024) {
                $error_msg = "Ukuran berkas PDF maksimal 20 MB.";
            } else {
                if (!is_dir("pdf")) {
                    mkdir("pdf", 0755, true);
                }
                $clean_pdf  = preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($pdf_name, PATHINFO_FILENAME));
                $target_pdf = "pdf/" . time() . "_" . $clean_pdf . ".pdf";

                if (move_uploaded_file($pdf_tmp, $target_pdf)) {
                    $pdf_bawaan = [
                        'pdf/Arsip_DKM-2024-001.pdf',
                        'pdf/Arsip_DKM-2023-001.pdf',
                        'pdf/Arsip_DKM-2022-001.pdf'
                    ];
                    if ($edit_mode && !empty($pdf_lama) && !in_array($pdf_lama, $pdf_bawaan) && file_exists($pdf_lama)) {
                        unlink($pdf_lama);
                    }
                    $path_pdf_final = $target_pdf;
                } else {
                    $error_msg = "Gagal mengunggah berkas PDF ke folder pdf/.";
                }
            }
        } elseif (!$edit_mode) {
            $error_msg = "Silakan pilih berkas PDF arsip pameran terlebih dahulu.";
        }
    }

    // 3. Simpan ke tabel_koleksi
    if (empty($error_msg)) {
        $no_inv_sql    = $jenis_data === 'arsip' ? "'" . mysqli_real_escape_string($conn, $nomor_inventaris) . "'" : "NULL";
        $judul_esc     = mysqli_real_escape_string($conn, $judul_karya);
        $seniman_esc   = mysqli_real_escape_string($conn, $nama_seniman);
        $kat_esc       = mysqli_real_escape_string($conn, $kategori_kode);
        $hal_sql       = $jenis_data === 'arsip' ? (int) $jumlah_halaman : "NULL";
        $gambar_db     = mysqli_real_escape_string($conn, $path_gambar_final);
        $pdf_sql       = $jenis_data === 'arsip' ? "'" . mysqli_real_escape_string($conn, $path_pdf_final) . "'" : "NULL";
        $deskripsi_esc = mysqli_real_escape_string($conn, $deskripsi);

        if ($edit_mode) {
            $sql_query = "UPDATE tabel_koleksi SET 
                            jenis_data = '$jenis_data',
                            nomor_inventaris = $no_inv_sql,
                            judul_karya = '$judul_esc',
                            nama_seniman = '$seniman_esc',
                            kategori_kode = '$kat_esc',
                            tahun_pembuatan = $tahun_pembuatan,
                            jumlah_halaman = $hal_sql,
                            gambar = '$gambar_db',
                            file_pdf = $pdf_sql,
                            deskripsi = '$deskripsi_esc'
                          WHERE id_koleksi = $edit_id";
        } else {
            $sql_query = "INSERT INTO tabel_koleksi 
                            (jenis_data, nomor_inventaris, judul_karya, nama_seniman, kategori_kode, tahun_pembuatan, jumlah_halaman, gambar, file_pdf, deskripsi) 
                          VALUES 
                            ('$jenis_data', $no_inv_sql, '$judul_esc', '$seniman_esc', '$kat_esc', $tahun_pembuatan, $hal_sql, '$gambar_db', $pdf_sql, '$deskripsi_esc')";
        }

        if (mysqli_query($conn, $sql_query)) {
            $gambar_lama = $path_gambar_final;
            $pdf_lama    = $path_pdf_final;
            $label_jenis = $jenis_data === 'arsip' ? 'Arsip pameran' : 'Karya seni';
            $success_msg = $edit_mode
                ? "Perubahan $label_jenis <strong>" . htmlspecialchars($judul_karya) . "</strong> berhasil disimpan!"
                : "$label_jenis <strong>" . htmlspecialchars($judul_karya) . "</strong> berhasil ditambahkan ke katalog!";
        } else {
            $error_msg = "Gagal menyimpan data ke basis data: " . mysqli_error($conn);
        }
    }
}

include "Layout/header.php";
?>

<main>
  <section class="container" style="padding: 20px 0 60px 0;">
    <div class="account-card" style="max-width: 660px; margin: 0 auto;">
      
      <a href="koleksi.php" class="btn-back">← Kembali ke Katalog Koleksi</a>

      <div style="margin-bottom: 20px;">
        <div class="eyebrow">Panel Admin DKM</div>
        <h2 style="color: var(--primary);">
          <?php if ($edit_mode): ?>
            <?= $jenis_data === 'arsip' ? 'Edit Arsip Pameran (PDF)' : 'Edit Koleksi Karya Seni' ?>
          <?php else: ?>
            Tambah Koleksi & Arsip Pameran
          <?php endif; ?>
        </h2>
        <p style="font-size: 14px; color: var(--muted); margin-top: 4px;">
          Kelola dokumentasi karya seni rupa maupun arsip publikasi pameran Dewan Kesenian Malang dalam satu formulir terpadu.
        </p>
      </div>

      <!-- Tab Pemilih Jenis Data (Murni PHP + HTML + CSS) -->
      <?php if (!$edit_mode): ?>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 24px; background: #faf8f5; padding: 6px; border-radius: 8px; border: 1px solid #e5dfd5;">
          <a href="tambah_koleksi.php?jenis=karya" style="text-align: center; padding: 10px; border-radius: 6px; font-size: 14px; font-weight: 600; text-decoration: none; <?= $jenis_data === 'karya' ? 'background: var(--primary); color: #fff;' : 'color: var(--ink);' ?>">
            Karya Seni (Foto 2D/3D)
          </a>
          <a href="tambah_koleksi.php?jenis=arsip" style="text-align: center; padding: 10px; border-radius: 6px; font-size: 14px; font-weight: 600; text-decoration: none; <?= $jenis_data === 'arsip' ? 'background: var(--primary); color: #fff;' : 'color: var(--ink);' ?>">
            Arsip Pameran (PDF)
          </a>
        </div>
      <?php endif; ?>

      <?php if (!empty($success_msg)): ?>
        <div style="background: #dcfce7; color: #166534; padding: 14px; border-radius: 6px; margin-bottom: 18px; border: 1px solid #4ade80;">
          <?= $success_msg ?> <a href="koleksi.php" style="font-weight: bold; text-decoration: underline;">Lihat di Katalog Koleksi →</a>
        </div>
      <?php endif; ?>

      <?php if (!empty($error_msg)): ?>
        <div style="background: #fee2e2; color: #991b1b; padding: 14px; border-radius: 6px; margin-bottom: 18px; border: 1px solid #f87171;">
          <?= htmlspecialchars($error_msg) ?>
        </div>
      <?php endif; ?>

      <form action="tambah_koleksi.php?jenis=<?= htmlspecialchars($jenis_data) ?><?= $edit_mode ? '&edit_id=' . $edit_id : '' ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="jenis_data" value="<?= htmlspecialchars($jenis_data) ?>" />
        <?php if ($edit_mode): ?>
          <input type="hidden" name="edit_id" value="<?= $edit_id ?>" />
        <?php endif; ?>

        <?php if ($jenis_data === 'arsip'): ?>
          <div class="form-group">
            <label for="nomor_inventaris">Nomor Inventaris <span class="required-star">*</span></label>
            <input type="text" id="nomor_inventaris" name="nomor_inventaris" class="form-input" placeholder="Contoh: DKM-2026-001" value="<?= htmlspecialchars($nomor_inventaris) ?>" required />
          </div>

          <div class="form-group">
            <label for="judul_karya">Judul Arsip Pameran <span class="required-star">*</span></label>
            <input type="text" id="judul_karya" name="judul_karya" class="form-input" value="<?= htmlspecialchars($judul_karya) ?>" required />
          </div>

          <div class="form-group">
            <label for="tahun_pembuatan">Tahun Terbit / Pameran <span class="required-star">*</span></label>
            <input type="number" id="tahun_pembuatan" name="tahun_pembuatan" class="form-input" min="1950" max="2030" value="<?= (int)$tahun_pembuatan ?>" required />
          </div>

          <div class="form-group">
            <label for="jumlah_halaman">Jumlah Halaman <span class="required-star">*</span></label>
            <input type="number" id="jumlah_halaman" name="jumlah_halaman" class="form-input" min="1" value="<?= htmlspecialchars((string)$jumlah_halaman) ?>" required />
          </div>

          <div class="form-group">
            <label for="gambar">
              <?= $edit_mode ? 'Ganti Poster / Gambar Sampul (Opsional)' : 'Unggah Poster / Gambar Sampul (Opsional, JPG/PNG/WEBP)' ?>
            </label>
            <input type="file" id="gambar" name="gambar" class="form-input" accept=".jpg,.jpeg,.png,.webp" />
          </div>

          <div class="form-group">
            <label for="file_pdf">
              <?= $edit_mode ? 'Ganti Berkas PDF (Opsional, kosongkan jika tidak diganti)' : 'Unggah Berkas PDF (Maks 20MB) <span class="required-star">*</span>' ?>
            </label>
            <input type="file" id="file_pdf" name="file_pdf" class="form-input" accept=".pdf" <?= $edit_mode ? '' : 'required' ?> />
          </div>

          <div class="form-group">
            <label for="deskripsi">Ringkasan Arsip Pameran</label>
            <textarea id="deskripsi" name="deskripsi" class="form-input" rows="4"><?= htmlspecialchars($deskripsi) ?></textarea>
          </div>
        <?php else: ?>
          <div class="form-group">
            <label for="judul_karya">Judul Karya Seni <span class="required-star">*</span></label>
            <input type="text" id="judul_karya" name="judul_karya" class="form-input" value="<?= htmlspecialchars($judul_karya) ?>" required />
          </div>

          <div class="form-group">
            <label for="nama_seniman">Nama Seniman <span class="required-star">*</span></label>
            <input type="text" id="nama_seniman" name="nama_seniman" class="form-input" value="<?= htmlspecialchars($nama_seniman) ?>" required />
          </div>

          <div class="form-group">
            <label for="kategori_kode">Kategori Karya <span class="required-star">*</span></label>
            <select id="kategori_kode" name="kategori_kode" class="form-input" required>
              <option value="">-- Pilih Kategori --</option>
              <option value="2D" <?= $kategori_kode === '2D' ? 'selected' : '' ?>>2D Artworks (Lukisan / Grafis)</option>
              <option value="3D" <?= $kategori_kode === '3D' ? 'selected' : '' ?>>3D Artworks (Patung / Instalasi)</option>
            </select>
          </div>

          <div class="form-group">
            <label for="tahun_pembuatan">Tahun Pembuatan <span class="required-star">*</span></label>
            <input type="number" id="tahun_pembuatan" name="tahun_pembuatan" class="form-input" min="1950" max="2030" value="<?= (int)$tahun_pembuatan ?>" required />
          </div>

          <div class="form-group">
            <label for="gambar">
              <?= $edit_mode ? 'Ganti Foto Karya (Opsional, kosongkan jika tidak diganti)' : 'Unggah Foto Karya (JPG/PNG/WEBP, Maks 5MB) <span class="required-star">*</span>' ?>
            </label>
            <input type="file" id="gambar" name="gambar" class="form-input" accept=".jpg,.jpeg,.png,.webp" <?= $edit_mode ? '' : 'required' ?> />
          </div>

          <div class="form-group">
            <label for="deskripsi">Deskripsi Karya <span class="required-star">*</span></label>
            <textarea id="deskripsi" name="deskripsi" class="form-input" rows="4" required><?= htmlspecialchars($deskripsi) ?></textarea>
          </div>
        <?php endif; ?>

        <button type="submit" class="btn" style="width: 100%; margin-top: 8px;">
          <?= $edit_mode ? 'Simpan Perubahan' : 'Simpan Data' ?>
        </button>
      </form>

    </div>
  </section>
</main>

<?php include "Layout/footer.php"; ?>