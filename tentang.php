<?php
session_start();
include "Layout/header.php";
?>

<main>
  <section class="container" style="padding: 40px 0 36px 0;">
    <div style="display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 32px; align-items: center;">
      <div>
        <div class="eyebrow">Profil Institusi</div>
        <h1 style="color: var(--primary); font-size: 36px; line-height: 1.2; margin: 8px 0 16px 0;">
          Dewan Kesenian Malang (DKM)
        </h1>
        <p style="font-size: 16px; line-height: 1.75; color: var(--text); margin-bottom: 14px;">
        Dewan Kesenian Malang (DKM) adalah lembaga wadah berhimpun, berproses, dan berekspresi bagi para seniman, budayawan, serta pekerja seni di Kota Malang yang resmi berdiri pada 31 Desember 1973. Sejak awal berdirinya, DKM hadir sebagai ruang dialog kreatif lintas generasi sekaligus mitra masyarakat dalam merawat kehidupan berkesenian di Malang Raya.
        </p>
      </div>

      <div>
        <img 
          src="Images/DKM.jpg" 
          alt="Gedung dan Kegiatan Dewan Kesenian Malang" 
          style="width: 100%; height: 310px; object-fit: cover; border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.08);" 
        />
      </div>
    </div>
  </section>

  <section style="background: #faf8f5; padding: 48px 0; border-top: 1px solid #ece6dd; border-bottom: 1px solid #ece6dd;">
    <div class="container">
      <div class="section-head" style="margin-bottom: 28px;">
        <div>
          <div class="eyebrow">Ruang Ekspresi & Komite</div>
          <h2>Peran Dewan Kesenian Malang</h2>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px;">
        <div style="background: #fff; padding: 22px; border-radius: 8px; border: 1px solid #e5dfd5;">
          <strong style="color: var(--primary); font-size: 17px; display: block; margin-bottom: 8px;">Pameran & Apresiasi Karya</strong>
          <p style="font-size: 14px; color: var(--muted); line-height: 1.65;">
            Menyelenggarakan pameran tunggal maupun pameran kolektif bagi perupa muda hingga maestro Malang untuk mempertemukan karya dengan penikmat seni.
          </p>
        </div>

        <div style="background: #fff; padding: 22px; border-radius: 8px; border: 1px solid #e5dfd5;">
          <strong style="color: var(--primary); font-size: 17px; display: block; margin-bottom: 8px;">Komite Kesenian</strong>
          <p style="font-size: 14px; color: var(--muted); line-height: 1.65;">
            Menaungi beragam bidang ekspresi budaya, meliputi Seni Rupa, Sastra, Teater, Musik, Tari, Film, serta Kesenian Tradisi khas Malang.
          </p>
        </div>

        <div style="background: #fff; padding: 22px; border-radius: 8px; border: 1px solid #e5dfd5;">
          <strong style="color: var(--primary); font-size: 17px; display: block; margin-bottom: 8px;">Diskusi & Lokakarya</strong>
          <p style="font-size: 14px; color: var(--muted); line-height: 1.65;">
            Membuka ruang belajar bersama melalui sarasehan budaya, bedah karya, dan lokakarya kreatif bagi pelajar, mahasiswa, dan komunitas seni.
          </p>
        </div>

        <div style="background: #fff; padding: 22px; border-radius: 8px; border: 1px solid #e5dfd5;">
          <strong style="color: var(--primary); font-size: 17px; display: block; margin-bottom: 8px;">Dokumentasi & Arsip Pameran</strong>
          <p style="font-size: 14px; color: var(--muted); line-height: 1.65;">
            Merawat catatan kuratorial, katalog pameran, dan arsip visual perjalanan seni rupa Kota Malang sebagai rujukan generasi mendatang.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="container" style="padding: 48px 0 72px 0;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 28px;">
      
      <div style="background: #fff; padding: 26px; border-radius: 10px; border: 1px solid #e5dfd5;">
        <div class="eyebrow">Sekretariat & Ruang Pamer</div>
        <h3 style="color: var(--primary); margin: 6px 0 14px 0;">Gedung Dewan Kesenian Malang</h3>
        <ul style="list-style: none; padding: 0; margin: 0; font-size: 14px; line-height: 1.85; color: var(--text);">
          <li><strong>Alamat:</strong> Jl. Majapahit No. 3, Kel. Kauman, Kec. Klojen, Kota Malang, Jawa Timur 65119</li>
          <li><strong>Berdiri Sejak:</strong> 31 Desember 1973</li>
          <li><strong>Komite Bidang:</strong> Seni Rupa, Sastra, Teater, Musik, Tari, Film & Tradisi</li>
          <li><strong>Jam Kunjungan Pameran:</strong> Selasa – Minggu, pukul 09.00 – 21.00 WIB</li>
        </ul>
      </div>

      <div style="background: #fff; padding: 26px; border-radius: 10px; border: 1px solid #e5dfd5; display: flex; flex-direction: column; justify-content: space-between;">
        <div>
          <div class="eyebrow">Katalog Digital DKM</div>
          <h3 style="color: var(--primary); margin: 6px 0 14px 0;">Jelajahi Karya & Arsip Pameran</h3>
          <p style="font-size: 14px; line-height: 1.75; color: var(--muted); margin-bottom: 18px;">
            Siapa saja dapat menjelajahi galeri karya seni rupa (2D & 3D) dan melihat informasi arsip pameran DKM secara terbuka. Untuk membaca maupun mengunduh dokumen PDF pameran, mengunduh gambar karya, serta membagikan tautan resmi koleksi, silakan daftar dan masuk sebagai anggota.
          </p>
        </div>
        <div>
          <a href="koleksi.php" class="btn">Lihat Katalog Koleksi</a>
        </div>
      </div>

    </div>
  </section>
</main>

<?php include "Layout/footer.php"; ?>