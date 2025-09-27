<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: login.php');
  exit;
}
// ...existing code...
  <?php
        include 'koneksi.php';
    ?>
    
<!DOCTYPE html>
    <?php
    
        $id_siswa = '';
        $nisn = '';
        $nama_siswa = '';
        $kelas = '';  
        $jenis_kelamin ='';
        $alamat = '';

  
    if(isset($_GET['edit'])) {
        $id_siswa = $_GET['edit'];
        //echo $id_siswa;
       // die();  

        $query = "SELECT * FROM tb_informasi_siswa WHERE id_siswa = '$id_siswa';";
        $sql = mysqli_query($conn, $query); 
        $result = mysqli_fetch_assoc($sql);

        $nisn = $result['nisn'];
        $nama_siswa = $result['nama_siswa'];
        $kelas = $result['kelas'];  
        $jenis_kelamin = $result['jenis_kelamin'];
        $alamat = $result['alamat'];

        //var_dump($result);
        //die();
    }
      ?>

<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informasi Sekolah</title>

  <!-- Bootstrap -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <script src="js/bootstrap.bundle.min.js">
  </script>
    <link rel="stylesheet" href="fontawesome/css/font-awesome.min.css">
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
  <div class="navbar mb-5">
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
    
      <!-- form control-->
      <div class="container">
      <form method="POST" action="proses.php" enctype="multipart/form-data">
      <input type="hidden" value="<?= $id_siswa; ?>" name="id_siswa">
  <div class="mb-3 row">
    <label for="nisn" class="col-sm-2 col-form-label">NISN</label>
    <div class="col-sm-10">
      <input required type="text" class="form-control" id="nisn" name="nisn" placeholder="Example 1"value="<?= $nisn; ?>">
    </div>
  </div>

  <div class="mb-3 row">
    <label for="nama" class="col-sm-2 col-form-label">Nama Siswa</label>
    <div class="col-sm-10">
      <input required type="text" class="form-control" id="nama" name="nama_siswa" placeholder="Ex: Fitri Dea Novela"value="<?= $nama_siswa; ?>">
    </div>
  </div>

      <div class="mb-3 row">
    <label for="kelas" class="col-sm-2 col-form-label">Kelas</label>
    <div class="col-sm-10">
      <input required type="text" class="form-control" id="kelas" name="kelas" placeholder="Ex: XII TJKT 1" value="<?= $kelas; ?>">
    </div>
  </div>

 <div class="mb-3 row">
  <label for="jenis_kelamin" class="col-sm-2 col-form-label">Jenis Kelamin</label>
  <div class="col-sm-10">
    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
      <option <?php if($jenis_kelamin == 'Laki-laki'){echo "selected"; } ?> value="Laki-laki" >Laki-laki</option>
      <option <?php if($jenis_kelamin == 'Perempuan'){echo "selected"; } ?>value="Perempuan" >Perempuan</option>
    </select>
  </div>
</div>


  <div class="mb-3 row">
    <label for="foto" class="col-sm-2 col-form-label">Foto Siswa</label>
    <div class="col-sm-10">
      <input  <?php if(isset($_GET['edit'])) { echo "required?";  } ?> class="form-control" type="file" id="foto" name="foto_siswa" id="foto" accept="image/*">
    </div>
  </div>

  <div class="mb-3 row">
    <label for="alamat" class="col-sm-2 col-form-label">Alamat Lengkap</label>
    <div class="col-sm-10">
      <textarea required class="form-control" id="alamat" name="alamat" rows="3"><?php echo $alamat ?></textarea>
    </div>
  </div>

  <div class="mb-3 row">
    <div class="col">
      <?php if(isset($_GET['edit'])) { ?>

        <button type="submit" name="aksi" value="edit" class="btn btn-success">
          <i class="fa fa-pencil" aria-hidden="true"></i> Simpan Perubahan
        </button>
      <?php } else { ?>
        <button type="submit" name="aksi" value="add" class="btn btn-primary">
          <i class="fa fa-floppy-o" aria-hidden="true"></i> Tambahkan
        </button>
      <?php } ?>
      <a href="datasiswa.php" type="button" class="btn btn-danger">
        <i class="fa fa-reply" aria-hidden="true"></i> Batal
      </a>
    </div>
  </div>

</form>


           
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
