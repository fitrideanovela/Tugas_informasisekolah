
<?php
session_start();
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
      <li>
        <li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">PROFILE</a>
  <ul class="dropdown-menu">
    <li><a class="dropdown-item" href="sejarah.php">Sejarah</a></li>
   <li><a class="dropdown-item" href="visi_misi.php">Visi & Misi</a></li>
   <li><a class="dropdown-item" href="sejarah.php">Struktur Organisasi</a></li>
   <li><a class="dropdown-item" href="sejarah.php">Data Guru</a></li>
   <li>
     <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'Admin') { ?>
       <a class="dropdown-item" href="datasiswa.php">Data Siswa</a>
     <?php } else if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'User') { ?>
       <a class="dropdown-item" href="profil_siswa.php">Data Siswa</a>
     <?php } else { ?>
       <a class="dropdown-item" href="login.php">Data Siswa</a>
     <?php } ?>
   </li>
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


  <!-- Banner -->
  <div class="container">
    <img src="images/smk2.jpg" alt="SMK" style="width: 95%; height: 400px; object-fit: cover;">
  </div>

  <!-- Data Siswa User Login -->
  <?php if (isset($_SESSION['user']) && isset($_SESSION['user']['siswa']) && $_SESSION['user']['siswa']) { $s = $_SESSION['user']['siswa']; ?>
    <div class="container mt-4 mb-4">
      <div class="card">
        <div class="card-header bg-primary text-white">Data Siswa Anda</div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-3">
              <?php if (!empty($s['foto_siswa'])) { ?>
                <img src="images/<?= htmlspecialchars($s['foto_siswa']) ?>" class="img-fluid rounded" style="max-height:120px;">
              <?php } else { ?>
                <span class="text-muted">Tidak ada foto</span>
              <?php } ?>
            </div>
            <div class="col-md-9">
              <table class="table table-borderless mb-0">
                <tr><th>NISN</th><td><?= htmlspecialchars($s['nisn']) ?></td></tr>
                <tr><th>Nama</th><td><?= htmlspecialchars($s['nama_siswa']) ?></td></tr>
                <tr><th>Kelas</th><td><?= htmlspecialchars($s['kelas']) ?></td></tr>
                <tr><th>Jenis Kelamin</th><td><?= htmlspecialchars($s['jenis_kelamin']) ?></td></tr>
                <tr><th>Alamat</th><td><?= htmlspecialchars($s['alamat']) ?></td></tr>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php } ?>

  <!-- Slogan -->
  <div class="navbar" style="display: flex; justify-content: center; align-items: center;">
    <img class="mt-4" src="images/slogan2.jpg" alt="slogan" style="width: 300px; height: 150px;">
  </div>

  <!-- Peta + Alamat -->
  <div style="display: flex; align-items: center; gap: 20px; margin: 40px;">
    <!-- Peta -->
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2844.0957083296767!2d104.10872252872912!3d-5.017486937162799!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e47858f3c4db647%3A0x350ecfcf5e6787c2!2sSMK%20Negeri%201%20Liwa!5e1!3m2!1sen!2sid!4v1757061977861!5m2!1sen!2sid" 
      width="400" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
    </iframe>

    <!-- Teks di samping -->
    <div>
      <h3>SMK Negeri 1 Liwa</h3>
      <p>
        Alamat: Jl. KH.Ahmad Dahlan No.142 X4M4+CH9 Padang Dalam,<br>
        Jl. Lintas Liwa Jl. KH Ahmad Dahlan, Padang Dalom, Kabupaten <br>
        Lampung Barat, Lampung 34816<br>
        📍 Klik lokasi di peta untuk navigasi.
      </p>
    </div>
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
