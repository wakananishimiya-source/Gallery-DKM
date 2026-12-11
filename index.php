<?php 
session_start();

$user_kat = strtolower(trim($_SESSION['user_category'] ?? '')); 
$is_logged_in = in_array($user_kat, ['user', 'admin']);

include "Layout/header.php"; 
?>

  <main>
    <section class="container hero">
      <div class="hero-copy">
        <h1>Jelajahi Koleksi Seni dan Arsip Pameran DKM</h1>
        <p>
          Ruang arsip digital untuk melihat karya seni dua dimensi, tiga dimensi, serta rekam jejak pameran DKM secara terbuka.
        </p>
        <div style="display: flex; gap: 14px; flex-wrap: wrap;">
          <a href="koleksi.php" class="btn">Katalog Koleksi</a>
          <a href="#archives" class="btn secondary">Lihat Arsip Pameran</a>
        </div>
      </div>

      <div class="hero-image">
        <img src="Images/mini-art-malang-2023-love-is-calling5-10062023-124650.jpg" alt="Preview Koleksi DKM" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;" />
      </div>
    </section>
    
    <section id="archives" class="archive-section" style="padding: 40px 0 80px 0;">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="eyebrow">Publikasi & Dokumentasi</div>
            <h2>Arsip Pameran</h2>
          </div>
          <p>
            Akses publikasi digital dan dokumentasi perjalanan pameran Dewan Kesenian Malang.
          </p>
        </div>

        <div class="archive-grid">
          
          <!-- Kartu 1 -->
          <article class="archive-card">
            <img src="Images/20240902160625img-20240901-141519-8270.webp" alt="Poster Pameran Ruang Kemungkinan" class="archive-img" />
            <div class="archive-info">
              <h3>Ruang Kemungkinan</h3>
              <p>Pameran kolektif tentang ruang, bentuk, dan persepsi visual.</p>
              <small>2024 · PDF · 20 Halaman</small>
            </div>
            <div class="archive-actions">
              <?php if (!$is_logged_in): ?>
                <a href="login.php" class="btn secondary">Login</a>
                <a href="daftar.php" class="btn">Daftar</a>
              <?php else: ?>
                <a href="pdf/Arsip_DKM-2024-001.pdf" target="_blank" class="btn secondary">Baca Arsip</a>
                <a href="pdf/Arsip_DKM-2024-001.pdf" class="btn" download>Unduh PDF</a>
              <?php endif; ?>
            </div>
          </article>

          <!-- Kartu 2 -->
          <article class="archive-card">
            <img src="Images/workshop seni.jpeg" alt="Poster Pameran Lintasan Material" class="archive-img" />
            <div class="archive-info">
              <h3>Lintasan Material</h3>
              <p>Eksplorasi material dan perubahan bentuk seni kontemporer.</p>
              <small>2023 · PDF · 36 Halaman</small>
            </div>
            <div class="archive-actions">
              <?php if (!$is_logged_in): ?>
                <a href="login.php" class="btn secondary">Login</a>
                <a href="daftar.php" class="btn">Daftar</a>
              <?php else: ?>
                <a href="pdf/Arsip_DKM-2023-001.pdf" target="_blank" class="btn secondary">Baca Arsip</a>
                <a href="pdf/Arsip_DKM-2023-001.pdf" class="btn" download>Unduh PDF</a>
              <?php endif; ?>
            </div>
          </article>

          <!-- Kartu 3 -->
          <article class="archive-card">
            <img src="Images/diskusi seni.jpg" alt="Diskusi Pameran DKM" class="archive-img" />
            <div class="archive-info">
              <h3>Catatan Pameran DKM</h3>
              <p>Dokumentasi sejarah dan rekam jejak pameran DKM.</p>
              <small>2022 · PDF · 30 Halaman</small>
            </div>
            <div class="archive-actions">
              <?php if (!$is_logged_in): ?>
                <a href="login.php" class="btn secondary">Login</a>
                <a href="daftar.php" class="btn">Daftar</a>
              <?php else: ?>
                <a href="pdf/Arsip_DKM-2022-001.pdf" target="_blank" class="btn secondary">Baca Arsip</a>
                <a href="pdf/Arsip_DKM-2022-001.pdf" class="btn" download>Unduh PDF</a>
              <?php endif; ?>
            </div>
          </article>

        </div>
      </div>
    </section>
  </main>

<?php include "Layout/footer.php"; ?>