<?php
session_start();
include "service/database.php";

$user_kat     = strtolower(trim($_SESSION['user_category'] ?? ''));
$is_logged_in = in_array($user_kat, ['user', 'admin']);

$id      = (int) ($_GET['id'] ?? 0);
$bagikan = ($is_logged_in && isset($_GET['bagikan']) && $_GET['bagikan'] === '1');

$protocol   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host       = $_SERVER['HTTP_HOST'] ?? 'localhost';
$script_dir = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');

if ($id > 0) {
    $q_item = mysqli_query($conn, "SELECT * FROM tabel_koleksi WHERE id_koleksi = $id LIMIT 1");
} else {
    $q_item = mysqli_query($conn, "SELECT * FROM tabel_koleksi ORDER BY id_koleksi ASC LIMIT 1");
}

$item_data = null;
if ($q_item && mysqli_num_rows($q_item) > 0) {
    $row       = mysqli_fetch_assoc($q_item);
    $item_id   = (int) $row['id_koleksi'];
    $share_url = $protocol . "://" . $host . $script_dir . "/detail.php?id=" . $item_id;

    // Deteksi menyeluruh apakah item ini merupakan Arsip Pameran
    $is_arsip = (
        strtolower(trim($row['jenis_data'] ?? '')) === 'arsip' ||
        strtoupper(trim($row['kategori_kode'] ?? '')) === 'ARSIP' ||
        !empty(trim($row['file_pdf'] ?? ''))
    );

    if ($is_arsip) {
        $no_inv = !empty(trim($row['nomor_inventaris'] ?? ''))
            ? $row['nomor_inventaris']
            : 'DKM-' . $row['tahun_pembuatan'] . '-' . str_pad((string)$item_id, 3, '0', STR_PAD_LEFT);

        $item_data = [
            'jenis' => 'arsip',
            'eyebrow' => 'Arsip Pameran DKM',
            'judul' => $row['judul_karya'],
            'subjudul' => 'Nomor Inventaris: ' . $no_inv,
            'media_img' => !empty($row['gambar']) ? $row['gambar'] : 'Images/diskusi seni.jpg',
            'file_download' => !empty($row['file_pdf']) ? $row['file_pdf'] : 'pdf/Arsip_DKM-' . $row['tahun_pembuatan'] . '-001.pdf',
            'share_link_toggle' => 'detail.php?id=' . $item_id . '&bagikan=1',
            'share_full_url' => $share_url,
            'info_rows' => [
                ['Nomor Inventaris', $no_inv],
                ['Tahun Terbit', $row['tahun_pembuatan']],
                ['Jumlah Halaman', (int)($row['jumlah_halaman'] ?? 0) > 0 ? (int)$row['jumlah_halaman'] . ' Halaman' : 'Dokumen Digital'],
                ['Format Arsip', 'Dokumen Digital (PDF)']
            ],
            'deskripsi' => trim($row['deskripsi'] ?? '') !== '' ? $row['deskripsi'] : 'Dokumen arsip publikasi pameran milik Dewan Kesenian Malang.'
        ];
    } else {
        $seniman_clean = preg_replace('/^Oleh\s+/i', '', trim($row['nama_seniman']));
        $item_data = [
            'jenis' => 'karya',
            'eyebrow' => $row['kategori_kode'] . ' Artworks',
            'judul' => $row['judul_karya'],
            'subjudul' => 'Oleh ' . $seniman_clean,
            'media_img' => $row['gambar'],
            'file_download' => $row['gambar'],
            'share_link_toggle' => 'detail.php?id=' . $item_id . '&bagikan=1',
            'share_full_url' => $share_url,
            'info_rows' => [
                ['Nama Seniman', $seniman_clean],
                ['Tahun Pembuatan', $row['tahun_pembuatan']],
                ['Kategori Karya', $row['kategori_kode'] . ' Artworks'],
                ['Status Koleksi', 'Koleksi Digital DKM']
            ],
            'deskripsi' => trim($row['deskripsi'] ?? '') !== '' ? $row['deskripsi'] : 'Karya koleksi digital yang didokumentasikan pada arsip Dewan Kesenian Malang.'
        ];
    }
}

include "Layout/header.php";
?>

  <style>
    .detail-card-single {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
    }

    .detail-image {
      background: var(--white);
      border: 1px solid var(--line);
      border-radius: 8px;
      padding: 16px;
    }

    .detail-image img {
      width: 100%;
      height: 420px;
      object-fit: cover;
      border-radius: 6px;
    }

    .detail-content {
      background: var(--white);
      border: 1px solid var(--line);
      border-radius: 8px;
      padding: 30px;
    }

    .info-table {
      width: 100%;
      margin: 20px 0;
      border-collapse: collapse;
    }

    .info-table td {
      padding: 10px 0;
      border-bottom: 1px solid var(--line);
      font-size: 14px;
    }

    .info-table td:first-child {
      color: var(--muted);
      width: 155px;
      font-weight: 600;
    }

    .download-box {
      margin-top: 28px;
      padding-top: 22px;
      border-top: 1px solid var(--line);
    }

    .share-panel {
      margin-top: 14px;
      background: #faf8f5;
      border: 1px solid #e5dfd5;
      border-radius: 8px;
      padding: 14px 16px;
    }

    .share-url-input {
      width: 100%;
      padding: 9px 12px;
      border: 1px solid #d6cfc4;
      border-radius: 6px;
      background: #fff;
      font-size: 13px;
      color: var(--ink);
      user-select: all;
      margin-top: 6px;
    }

    @media (max-width: 768px) {
      .detail-card-single {
        grid-template-columns: 1fr;
      }
    }
  </style>

  <main>
    <section class="container" style="padding: 40px 0 60px 0;">
      
      <div style="margin-bottom: 24px;">
        <a href="koleksi.php" class="btn secondary">← Kembali ke Katalog Koleksi</a>
      </div>

      <?php if (!$item_data): ?>
        <div style="background: #fff; padding: 32px; border-radius: 8px; border: 1px solid var(--line); text-align: center;">
          <h2 style="color: var(--primary); margin-bottom: 8px;">Data Tidak Ditemukan</h2>
          <p style="color: var(--muted);">Koleksi atau arsip pameran yang kamu cari tidak tersedia.</p>
        </div>
      <?php else: ?>
        <div class="detail-card-single">
          <div class="detail-image">
            <img src="<?= htmlspecialchars($item_data['media_img']) ?>" alt="<?= htmlspecialchars($item_data['judul']) ?>" />
          </div>

          <div class="detail-content">
            <div class="eyebrow"><?= htmlspecialchars($item_data['eyebrow']) ?></div>
            <h1 style="color: var(--primary); font-size: 32px; margin-bottom: 8px;"><?= htmlspecialchars($item_data['judul']) ?></h1>
            <p style="color: var(--muted); font-size: 17px; font-weight: 600;"><?= htmlspecialchars($item_data['subjudul']) ?></p>

            <table class="info-table">
              <?php foreach ($item_data['info_rows'] as $baris): ?>
                <tr>
                  <td><?= htmlspecialchars($baris[0]) ?></td>
                  <td><?= htmlspecialchars((string)$baris[1]) ?></td>
                </tr>
              <?php endforeach; ?>
            </table>

            <div style="margin-top: 20px;">
              <h3 style="color: var(--primary); margin-bottom: 8px; font-size: 16px;">Deskripsi:</h3>
              <p style="color: var(--ink); font-size: 15px; line-height: 1.65;">
                <?= nl2br(htmlspecialchars($item_data['deskripsi'])) ?>
              </p>
            </div>

            <!-- Kontrol Hak Akses Unduh & Bagikan -->
            <div class="download-box">
              <div class="eyebrow" style="margin-bottom: 10px;">
                <?= $item_data['jenis'] === 'arsip' ? 'Akses Dokumen Arsip' : 'Akses & Bagikan Karya' ?>
              </div>

              <?php if ($is_logged_in): ?>
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                  <?php if ($item_data['jenis'] === 'arsip'): ?>
                    <a href="<?= htmlspecialchars($item_data['file_download']) ?>" target="_blank" class="btn secondary">
                      Baca PDF
                    </a>
                    <a href="<?= htmlspecialchars($item_data['file_download']) ?>" class="btn" download>
                      Unduh PDF
                    </a>
                    <a href="<?= htmlspecialchars($item_data['share_link_toggle']) ?>" class="btn secondary">
                      Bagikan
                    </a>
                  <?php else: ?>
                    <a href="<?= htmlspecialchars($item_data['file_download']) ?>" class="btn" download>
                      Unduh Gambar Karya
                    </a>
                    <a href="<?= htmlspecialchars($item_data['share_link_toggle']) ?>" class="btn secondary">
                      Bagikan
                    </a>
                  <?php endif; ?>
                </div>

                <?php if ($bagikan): ?>
                  <div class="share-panel">
                    <strong style="font-size: 13px; color: var(--primary); display: block;">
                      Tautan <?= $item_data['jenis'] === 'arsip' ? 'Arsip Pameran' : 'Koleksi Karya' ?> Siap Dibagikan:
                    </strong>
                    <input 
                      type="text" 
                      class="share-url-input" 
                      value="<?= htmlspecialchars($item_data['share_full_url']) ?>" 
                      readonly 
                    />
                    <small style="display: block; color: var(--muted); margin-top: 6px; font-size: 12px;">
                      Klik kolom tautan di atas lalu tekan <strong>Ctrl + C</strong> untuk menyalin dan membagikan rujukan resmi koleksi Dewan Kesenian Malang.
                    </small>
                  </div>
                <?php endif; ?>

              <?php else: ?>
                <div style="background: #faf8f5; border: 1px solid #e5dfd5; border-radius: 8px; padding: 16px;">
                  <p style="font-size: 14px; color: var(--muted); margin-bottom: 12px;">
                    Silakan <strong>Login</strong> atau <strong>Daftar</strong> terlebih dahulu untuk <?= $item_data['jenis'] === 'arsip' ? 'membaca dan mengunduh dokumen PDF arsip pameran serta membagikan tautan resmi' : 'mengunduh gambar karya seni serta membagikan tautan resmi koleksi' ?>.
                  </p>
                  <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="login.php" class="btn">Login Anggota</a>
                    <a href="daftar.php" class="btn secondary">Daftar Akun</a>
                  </div>
                </div>
              <?php endif; ?>
            </div>

          </div>
        </div>
      <?php endif; ?>

    </section>
  </main>

<?php include "Layout/footer.php"; ?>