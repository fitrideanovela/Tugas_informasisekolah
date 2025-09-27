  <?php
  session_start();
  if (!isset($_SESSION['user'])) {
    $_SESSION['last_url'] = basename(__FILE__);
    header('Location: login.php');
    exit;
  }
  if ($_SESSION['user']['role'] !== 'Admin') {
    header('Location: index.php');
    exit;
  }
  include 'koneksi.php';
  $query = "SELECT * FROM tb_informasi_siswa";
  $sql = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informasi Sekolah</title>

  <!-- Bootstrap CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="fontawesome/css/font-awesome.min.css">
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }
    .navbar {
      display: flex;
      align-items: center;
      background: white;
      padding: 10px 30px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .navbar img {
      height: 60px;
      margin-right: 15px;
    }
    .brand {
      flex-grow: 1;
    }
    .brand h1 {
      margin: 0;
      font-size: 22px;
      color: #002060;
    }
    .nav-links {
      list-style: none;
      display: flex;
      margin: 0;
      padding: 0;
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
    .dropdown-content {
      display: none;
      position: absolute;
      background: white;
      min-width: 160px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
      z-index: 1;
    }
    .nav-links li:hover .dropdown-content {
      display: block;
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
  

  <div class="container">
    <h1 class="mt-5">Data Siswa</h1>
      <a href="keloladatasiswa.php" type="button" class="btn btn-primary mb-4">
        <i class="fa fa-plus"></i> 
      Tambah Data</a>
      <div class="table-responsive">
    <table id="dt" class="table align-middle table-hover table-border"> 
      <thead>
          <tr>
            <th>No.</th>
            <th>NISN</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Jenis Kelamin</th>
            <th>Foto Siswa</th>
            <th>Alamat</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          while($row = mysqli_fetch_assoc($sql)) {
            $id     = (int)$row['id_siswa'];
            $nisn   = htmlspecialchars($row['nisn']);
            $nama   = htmlspecialchars($row['nama_siswa']);
            $kelas  = htmlspecialchars($row['kelas']);
            $jk     = htmlspecialchars($row['jenis_kelamin']);
            $alamat = htmlspecialchars($row['alamat']);
            $foto   = htmlspecialchars($row['foto_siswa']);
          ?>
            <tr>
              <td><?= $no++; ?></td>
              <td><?= $nisn; ?></td>
              <td><?= $nama; ?></td>
              <td><?= $kelas; ?></td>
              <td><?= $jk; ?></td>
              <td>
                <?php if(!empty($foto)) { ?>
                  <img src="images/<?= $foto; ?>" width="60" height="70" alt="foto">
                <?php } else { ?>
                  <span class="text-muted">Tidak ada foto</span>
                <?php } ?>
              </td>
              <td><?= $alamat; ?></td>
              <td>
                <a href="keloladatasiswa.php?edit=<?= $id; ?>" class="btn btn-success btn-sm">
                  <i class="fa fa-pencil"></i> Edit
                </a>
                <a href="proses.php?hapus=<?= $id; ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                  <i class="fa fa-trash"></i> Delete
                </a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="mb-5" ></div>



  <!-- JS: jQuery -> Bootstrap -> DataTables -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

  <script>
    $(document).ready(function() {
      $('#dt').DataTable({
        language: {
          search: "Cari:",
          lengthMenu: "Tampilkan _MENU_ data per halaman",
          zeroRecords: "Tidak ditemukan data yang sesuai",
          info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
          infoEmpty: "Tidak ada data",
          infoFiltered: "(disaring dari total _MAX_ data)"
        }
      });
    });
  </script>
</body>
</html>
  <!-- Footer -->
  <footer style="background:#f1f1f1; padding:20px; text-align:left; margin-top:10px;">
    <div class="contact-section">
      <h4>📞 Contact Us</h4>

      <div class="contact-item" margin-top:10px;>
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
<style>
  .contact-item img {
    width: 40px;
    height: 40px;
    margin-right: 8px; /* beri jarak ke teks */
    vertical-align: middle;
  }
  .contact-item a {
    font-size: 18px; /* opsional: atur ukuran teks link */
    text-decoration: none;
    color: #000;
  }
</style>

  </footer>

</body>
</html>
