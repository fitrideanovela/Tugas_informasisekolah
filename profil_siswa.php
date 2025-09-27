<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: login.php');
  exit;
}
$s = $_SESSION['user']['siswa'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Siswa</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div style="position:fixed; top:10px; right:10px;">
    <?php if (isset($_SESSION['user'])) { ?>
      <span>Hello, <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
      <a href="logout.php" class="btn btn-sm btn-outline-secondary">Logout</a>
    <?php } else { ?>
      <a href="login.php" class="btn btn-sm btn-primary">Login</a>
    <?php } ?>
  </div>
  <div class="container mt-5">
    <div class="card">
      <div class="card-header bg-primary text-white">Profil Siswa</div>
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
</body>
</html>
