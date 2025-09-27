<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: login.php');
  exit;
}
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informasi Sekolah</title>

  <!-- Bootstrap -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <script src="js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }

    /* Navbar Container */
    .navbar {
      display: flex;
      align-items: center;
      background: white;
      padding: 10px 30px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    /* Logo */
    .navbar img {
      height: 60px;
      margin-right: 15px;
    }

    /* Judul Sekolah */
    .brand {
      flex-grow: 1;
    }
    .brand h1 {
      margin: 0;
      font-size: 22px;
      color: #002060;
    }
    .brand p {
      margin: 0;
      font-size: 14px;
      color: #002060;
      font-weight: bold;
    }

    /* Menu */
    .nav-links {
      list-style: none;
      display: flex;
      margin: 0;
      padding: 0;
    }
    .nav-links li {
      position: relative;
    }
    .nav-links a {
      text-decoration: none;
      color: #000;
      padding: 14px 20px;
      display: block;
    }
    .nav-links a:hover {
      color: #0099cc;
    }
    .nav-links .active {
      color: #0099cc;
      font-weight: bold;
    }

    /* Dropdown */
    .dropdown-content {
      display: none;
      position: absolute;
      top: 50px;
      left: 0;
      background: white;
      min-width: 160px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
      z-index: 1;
    }
    .dropdown-content a {
      padding: 10px 15px;
      color: black;
    }
    .dropdown-content a:hover {
      background: #f0f0f0;
    }
    .nav-links li:hover .dropdown-content {
      display: block;
    }

    /* Contact Section */
    .contact-section {
      max-width: 400px;
    }
    .contact-item {
      display: flex;
      align-items: center;
      margin: 10px 0;
      gap: 10px;
    }
    .contact-item img {
      width: 30px;
      height: 30px;
      object-fit: contain;
    }
    .contact-item a {
      text-decoration: none;
      color: #000;
    }
    .contact-item a:hover {
      color: #0099cc;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <div class="navbar">
    <!-- Logo -->
    <img src="images/logo smk.jpg" alt="Logo Sekolah">

    <!-- Nama Sekolah -->
    <div class="brand">
      <h1>SMK Negeri 1 Liwa</h1>
    </div>

    <!-- Menu -->
    <ul class="nav-links">
      <li><a href="index.php">HOME</a></li>
        <li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">PROFILE</a>
  <ul class="dropdown-menu">
    <li><a class="dropdown-item" href="sejarah.php">Sejarah</a></li>
   <li><a class="dropdown-item" href="visi_misi.php">Visi & Misi</a></li>
   <li><a class="dropdown-item" href="sejarah.php">Struktur Organisasi</a></li>
   <li><a class="dropdown-item" href="sejarah.php">Data Guru</a></li>
   <li><a class="dropdown-item" href="datasiswa.php">Data Siswa</a></li>
   <li><a class="dropdown-item" href="sejarah.php">Raport</a></li>
  </ul>
</li>
      <li>
        <a href="#">PROGRAM ▾</a>
        <div class="dropdown-content">
          <a href="#">Program Keahlian</a>
          <a href="#">Extracurricular</a>
        </div>
      </li>
      <li><a href="#">PILKETOS</a></li>
      <li>
        <a href="#">PENGUMUMAN & KEGIATAN ▾</a>
        <div class="dropdown-content">
          <a href="#">Pengumuman</a>
          <a href="#">Kegiatan</a>
        </div>
      </li>
    </ul>
  </div>
  <div style="margin-left:auto; margin-right:30px;">
    <?php if (isset($_SESSION['user'])) { ?>
      <div style="display:flex;align-items:center;gap:10px;">
        <span>Hello, <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
        <a href="logout.php" class="btn btn-sm btn-outline-secondary">Logout</a>
      </div>
    <?php } else { ?>
      <a href="login.php" class="btn btn-sm btn-primary">Login</a>
      <a href="register.php" class="btn btn-sm btn-link">Register</a>
    <?php } ?>
  </div>

<div class="container" style="max-width: 900px; margin: 50px auto; padding: 20px; line-height: 1.6;">
  <h1 style="margin-bottom: 20px;">VISI & MISI SMK Negeri 1 Liwa</h1>
  
  <h4><b>Visi</b></h4>
  <p style="text-align: justify;">
    Menjadi sekolah kejuruan yang unggul, kompetitif, berkarakter kebangsaan, dan adaptif.
  </p> 

  <h4 style="margin-top: 30px;"><b>Misi</b></h4>
  <ol style="text-align: justify;">
    <li><b>Pengembangan Iman dan Takwa:</b> Menanamkan dan meningkatkan iman dan takwa kepada Tuhan Yang Maha Esa serta berakhlakul karimah pada seluruh warga sekolah.</li>
    <li><b>Peningkatan Kompetensi:</b> Melaksanakan pendidikan dan pelatihan secara optimal dalam lingkungan pembelajaran yang kondusif dan berorientasi pada kompetensi pendidikan nasional.</li>
    <li><b>Pembentukan Karakter:</b> Menghasilkan lulusan yang berkarakter, berbudaya, dan memiliki nasionalisme yang kuat serta berwawasan lingkungan.</li>
    <li><b>Profesionalisme dan Inovasi:</b> Menyiapkan tenaga kerja yang terampil, profesional, inovatif, dan produktif sesuai bidang keahliannya.</li>
    <li><b>Daya Saing Global:</b> Menyiapkan lulusan yang mampu bersaing dan beradaptasi dengan perkembangan dunia kerja dan industri, serta memiliki kemampuan untuk berwirausaha.</li>
    <li><b>Penguasaan IPTEK:</b> Membekali peserta didik dengan ilmu pengetahuan dan teknologi (IPTEK) agar mampu berpikir rasional dan inovatif.</li>
  </ol>
</div>



  

  <!-- Footer -->
  <footer style="background:#f1f1f1; padding:20px; text-align:left; margin-top:40px;">
    <div class="contact-section">
      <h4>📞 Contact Us</h4>

      <div class="contact-item">
        <img src="images/instagram.jpg" alt="Instagram">
        <a href="https://www.instagram.com/smkn1liwa">smkn1liwa</a>
      </div>

      <div class="contact-item">
        <img src="images/youtube.jpg" alt="YouTube">
        <a href="https://www.youtube.com/@smkn1liwa">SMKN 1 Liwa</a>
      </div>

      <div class="contact-item">
        <img src="images/facebook.png" alt="Facebook">
        <a href="https://www.facebook.com/smkn1liwa/?locale=id_ID">SMKN 1 Liwa</a>
      </div>

      <div class="contact-item">
        <img src="images/tiktok.png" alt="TikTok">
        <a href="https://www.tiktok.com/@smkn1liwa">smkn1liwa</a>
      </div>
    </div>
  </footer>

  
</body>
</html>
