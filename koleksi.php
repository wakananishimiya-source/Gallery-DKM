<?php 
session_start();
include "service/database.php";

$user_kat = strtolower(trim($_SESSION['user_category'] ?? ''));
$selected_category = $_GET['category'] ?? '';
$keyword = trim($_GET['keyword'] ?? '');
$notif_msg = "";

if ($user_kat === 'admin' && isset($_GET['hapus_id'])) {
    $hapus_id = (int) $_GET['hapus_id'];
    $q_cek = mysqli_query($conn, "SELECT jenis_data, gambar, file_pdf FROM tabel_koleksi WHERE id_koleksi = $hapus_id LIMIT 1");
    if ($q_cek && mysqli_num_rows($q_cek) > 0) {
        $data_lama = mysqli_fetch_assoc($q_cek);
        $aset_gambar_bawaan = [
            'Images/harmoni warna.jpg',
            'Images/cerita brawijaya.jpg',
            'Images/lukissan bromo.jpg',
            'Images/artwork-1398921359.jpg',
            'Images/20240902160625img-20240901-141519-8270.webp',
            'Images/workshop seni.jpeg',
            'Images/diskusi seni.jpg'
        ];
        $aset_pdf_bawaan = [
            'pdf/Arsip_DKM-2024-001.pdf',
            'pdf/Arsip_DKM-2023-001.pdf',
            'pdf/Arsip_DKM-2022-001.pdf'
        ];

        if (!empty($data_lama['gambar']) && !in_array($data_lama['gambar'], $aset_gambar_bawaan) && file_exists($data_lama['gambar'])) {
            unlink($data_lama['gambar']);
        }
        if (!empty($data_lama['file_pdf']) && !in_array($data_lama['file_pdf'], $aset_pdf_bawaan) && file_exists($data_lama['file_pdf'])) {
            unlink($data_lama['file_pdf']);
        }

        mysqli_query($conn, "DELETE FROM tabel_koleksi WHERE id_koleksi = $hapus_id");
        header("Location: koleksi.php?status=terhapus");
        exit();
    }
}

if (isset($_GET['status']) && $_GET['status'] === 'terhapus') {
    $notif_msg = "Data berhasil dihapus dari basis data.";
}

$daftar_karya = [];
$daftar_arsip = [];

$result_db = mysqli_query($conn, "SELECT * FROM tabel_koleksi ORDER BY id_koleksi ASC");
if ($result_db && mysqli_num_rows($result_db) > 0) {
    while ($row = mysqli_fetch_assoc($result_db)) {
        if ($row['jenis_data'] === 'arsip') {
            $daftar_arsip[] = [
                'id_db' => (int) $row['id_koleksi'],
                'nomor_inventaris' => $row['nomor_inventaris'] ?? '-',
                'judul' => $row['judul_karya'],
                'tahun' => $row['tahun_pembuatan'],
                'halaman' => (int) ($row['jumlah_halaman'] ?? 0),
                'deskripsi' => $row['deskripsi'] ?? '',
                'sampul' => !empty($row['gambar']) ? $row['gambar'] : 'Images/diskusi seni.jpg',
                'link' => 'detail.php?id=' . (int) $row['id_koleksi']
            ];
        } else {
            $nama_seniman = $row['nama_seniman'];
            if (stripos($nama_seniman, 'Oleh ') !== 0) {
                $nama_seniman = 'Oleh ' . $nama_seniman;
            }
            $daftar_karya[] = [
                'id_db' => (int) $row['id_koleksi'],
                'judul' => $row['judul_karya'],
                'seniman' => $nama_seniman,
                'kategori_kode' => $row['kategori_kode'],
                'kategori_label' => $row['kategori_kode'] . ' Artworks',
                'tahun' => $row['tahun_pembuatan'],
                'gambar' => $row['gambar'],
                'link' => 'detail.php?id=' . (int) $row['id_koleksi']
            ];
        }
    }
}

$hasil_karya = array_filter($daftar_karya, function ($karya) use ($selected_category, $keyword) {
    if ($selected_category === 'ARSIP') return false;
    $cocok_kategori = ($selected_category === '') || ($karya['kategori_kode'] === $selected_category);
    $cocok_keyword = ($keyword === '') 
        || (stripos($karya['judul'], $keyword) !== false) 
        || (stripos($karya['seniman'], $keyword) !== false);

    return $cocok_kategori && $cocok_keyword;
});

$hasil_arsip = array_filter($daftar_arsip, function ($arsip) use ($selected_category, $keyword) {
    if ($selected_category === '2D' || $selected_category === '3D') return false;
    $cocok_keyword = ($keyword === '') 
        || (stripos($arsip['judul'], $keyword) !== false) 
        || (stripos($arsip['nomor_inventaris'], $keyword) !== false)
        || (stripos($arsip['deskripsi'], $keyword) !== false);

    return $cocok_keyword;
});

include "Layout/header.php"; 
?>

  <style>
    /* Samakan warna kartu arsip di halaman koleksi menjadi putih seperti kartu koleksi */
    #arsip-pameran .archive-card {
      background: var(--white, #ffffff);
      border: 1px solid var(--line, #e5dfd5);
    }
  </style>

  <main>
    <section class="container" style="padding: 20px 0 40px 0;">

      <?php if (!empty($notif_msg)): ?>
        <div style="background: #dcfce7; color: #166534; padding: 14px 18px; border-radius: 6px; margin-bottom: 24px; border: 1px solid #4ade80;">
          <?= htmlspecialchars($notif_msg) ?>
        </div>
      <?php endif; ?>

      <?php if (isset($_GET['error']) && $_GET['error'] === 'akses_ditolak'): ?>
        <div style="background: #fee2e2; color: #991b1b; padding: 14px 18px; border-radius: 6px; margin-bottom: 24px; border: 1px solid #f87171;">
          <strong>Akses Ditolak:</strong> Fitur pengelolaan koleksi dan arsip pameran khusus untuk <strong>Admin DKM</strong>.
        </div>
      <?php endif; ?>
    
      <div class="section-head">
        <div>
          <div class="eyebrow" style="color: #BD4444; font-weight: bold; letter-spacing: 1px;">REPOSITORI DIGITAL</div>
          <h2 style="color: #6D0808; margin-top: 4px;">Katalog Koleksi & Arsip Pameran DKM</h2>
        </div>
        <?php if ($user_kat === 'admin'): ?>
          <div>
            <a href="tambah_koleksi.php" class="btn">+ Tambah Data</a>
          </div>
        <?php endif; ?>
      </div>

      <div class="search-filter-box">
        <form action="koleksi.php" method="GET" class="search-filter-form">
          <div class="filter-field">
            <label for="filter-category">Jenis / Kategori</label>
            <select id="filter-category" name="category">
              <option value="">-- Semua Koleksi & Arsip --</option>
              <option value="2D" <?= $selected_category === '2D' ? 'selected' : '' ?>>Karya Seni 2D (Lukisan/Grafis)</option>
              <option value="3D" <?= $selected_category === '3D' ? 'selected' : '' ?>>Karya Seni 3D (Patung/Instalasi)</option>
              <option value="ARSIP" <?= $selected_category === 'ARSIP' ? 'selected' : '' ?>>Arsip Pameran (Dokumen PDF)</option>
            </select>
          </div>

          <div class="filter-field grow">
            <label for="filter-keyword">Cari Karya, Seniman, atau Arsip Pameran</label>
            <input 
              type="search" 
              id="filter-keyword" 
              name="keyword" 
              placeholder="Ketik judul karya, nama seniman, atau judul pameran..." 
              value="<?= htmlspecialchars($keyword) ?>"
            />
          </div>

          <div class="filter-buttons">
            <button type="submit" class="btn-submit">Cari</button>
            <a href="koleksi.php" class="btn-reset-link">Reset</a>
          </div>
        </form>
      </div>

      <?php if ($selected_category !== 'ARSIP'): ?>
        <div class="section-head" style="margin-top: 40px;">
          <div>
            <h2>Koleksi Karya Seni</h2>
          </div>
        </div>

        <div class="works-grid">
          <?php if (empty($hasil_karya)): ?>
            <p style="grid-column: 1 / -1; color: #666; padding: 20px 0;">
              Karya seni yang sesuai dengan filter tidak ditemukan.
            </p>
          <?php else: ?>
            <?php foreach ($hasil_karya as $karya): ?>
              <article class="work-card">
                <img src="<?= htmlspecialchars($karya['gambar']) ?>" alt="<?= htmlspecialchars($karya['judul']) ?>" />
                <div class="work-info">
                  <h3><?= htmlspecialchars($karya['judul']) ?></h3>
                  <p><?= htmlspecialchars($karya['seniman']) ?></p>
                  <div class="work-meta">
                    <span><?= htmlspecialchars($karya['kategori_label']) ?></span> · <span><?= htmlspecialchars($karya['tahun']) ?></span>
                  </div>
                  <a href="<?= htmlspecialchars($karya['link']) ?>" class="btn secondary" style="text-align: center;">Lihat Detail</a>

                  <?php if ($user_kat === 'admin'): ?>
                    <div style="display: flex; gap: 8px; margin-top: 10px;">
                      <a href="tambah_koleksi.php?edit_id=<?= $karya['id_db'] ?>" style="flex: 1; text-align: center; padding: 7px; border-radius: 6px; font-size: 12px; font-weight: 600; background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; text-decoration: none;">
                        Edit
                      </a>
                      <a href="koleksi.php?hapus_id=<?= $karya['id_db'] ?>" style="flex: 1; text-align: center; padding: 7px; border-radius: 6px; font-size: 12px; font-weight: 600; background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; text-decoration: none;">
                        Hapus
                      </a>
                    </div>
                  <?php endif; ?>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </section>

    <?php if ($selected_category === '' || $selected_category === 'ARSIP'): ?>
      <section id="arsip-pameran" style="padding: 20px 0 80px 0;">
        <div class="container">
          <div class="section-head">
            <div>
              <h2>Arsip Pameran</h2>
            </div>
          </div>

          <div class="archive-grid">
            <?php if (empty($hasil_arsip)): ?>
              <p style="grid-column: 1 / -1; color: #666; padding: 20px 0;">
                Arsip pameran yang sesuai dengan pencarian tidak ditemukan.
              </p>
            <?php else: ?>
              <?php foreach ($hasil_arsip as $arsip): ?>
                <?php
                  $ringkasan = trim($arsip['deskripsi'] ?? '') !== ''
                      ? $arsip['deskripsi']
                      : 'Dokumentasi pameran dan catatan kuratorial Dewan Kesenian Malang.';
                ?>
                <article class="archive-card">
                  <img src="<?= htmlspecialchars($arsip['sampul']) ?>" alt="<?= htmlspecialchars($arsip['judul']) ?>" class="archive-img" />
                  <div class="archive-info">
                    <h3><?= htmlspecialchars($arsip['judul']) ?></h3>
                    <p><?= htmlspecialchars($ringkasan) ?></p>
                    <small><?= htmlspecialchars($arsip['tahun']) ?> · PDF · <?= (int)$arsip['halaman'] ?> Halaman</small>
                  </div>

                  <div class="archive-actions" style="flex-direction: column; gap: 8px;">
                    <a href="<?= htmlspecialchars($arsip['link']) ?>" class="btn secondary" style="width: 100%; text-align: center;">Lihat Detail</a>

                    <?php if ($user_kat === 'admin'): ?>
                      <div style="display: flex; gap: 8px; width: 100%;">
                        <a href="tambah_koleksi.php?edit_id=<?= $arsip['id_db'] ?>" style="flex: 1; text-align: center; padding: 7px; border-radius: 6px; font-size: 12px; font-weight: 600; background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; text-decoration: none;">
                          Edit
                        </a>
                        <a href="koleksi.php?hapus_id=<?= $arsip['id_db'] ?>" style="flex: 1; text-align: center; padding: 7px; border-radius: 6px; font-size: 12px; font-weight: 600; background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; text-decoration: none;">
                          Hapus
                        </a>
                      </div>
                    <?php endif; ?>
                  </div>
                </article>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>
  </main>

<?php include "Layout/footer.php"; ?>