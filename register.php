
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi Akun</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #e6e6fa;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .btn-custom {
      background-color: #6f42c1;
      color: white;
    }
    .btn-custom:hover {
      background-color: #5a32a3;
    }
  </style>
</head>
<body>
  <div class="card p-4" style="width: 400px;">
    <h3 class="text-center mb-4">Registrasi Akun</h3>
    <form action="fungsi.php?act=register" method="POST" autocomplete="off">
      <div class="mb-3">
        <label for="name" class="form-label">Nama Lengkap</label>
        <input type="text" name="name" id="name" class="form-control" placeholder="Masukkan nama lengkap" required>
      </div>
      <div class="mb-3">
        <label for="nisn" class="form-label">NISN</label>
        <input type="text" name="nisn" id="nisn" class="form-control" placeholder="Masukkan NISN siswa" required>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" class="form-control" placeholder="Masukkan email aktif" required>
      </div>
      <div class="mb-3">
        <label for="role" class="form-label">Daftar Sebagai</label>
        <select name="role" id="role" class="form-select" required>
          <option value="User">User</option>
          <option value="Admin">Admin</option>
        </select>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="Password minimal 5 karakter" required>
      </div>
      <div class="mb-3">
        <label for="confirm_password" class="form-label">Konfirmasi Password</label>
        <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Ulangi password" required>
      </div>
      <button type="submit" class="btn btn-custom w-100">Daftar Sekarang</button>
    </form>
    <p class="text-center mt-3">
      Sudah punya akun? <a href="login.php">Login di sini</a>
    </p>
  </div>
</body>
</html>
