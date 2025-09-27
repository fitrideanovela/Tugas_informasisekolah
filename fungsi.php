<?php
// Proses login user
if (isset($_GET['act']) && $_GET['act'] === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    include_once 'koneksi.php';
    session_start();
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $q = mysqli_query($conn, "SELECT * FROM tb_user WHERE email='$email' LIMIT 1");
    if ($row = mysqli_fetch_assoc($q)) {
        if (password_verify($password, $row['password'])) {
            // Ambil data siswa berdasarkan NISN
            $nisn = $row['nisn'];
            $qSiswa = mysqli_query($conn, "SELECT * FROM tb_informasi_siswa WHERE nisn='$nisn' LIMIT 1");
            $siswa = mysqli_fetch_assoc($qSiswa);
            // Regenerate session ID untuk keamanan dan kestabilan session
            session_regenerate_id(true);
            // Simpan ke session
            $_SESSION['user'] = [
                'id_user' => $row['id_user'],
                'name' => $row['name'],
                'email' => $row['email'],
                'role' => $row['role'],
                'nisn' => $nisn,
                'siswa' => $siswa
            ];
            $redirect = 'index.php';
            if (isset($_SESSION['last_url'])) {
                $file = basename($_SESSION['last_url']);
                // Hanya izinkan file .php di folder utama
                if (preg_match('/^[a-zA-Z0-9_\-]+\.php$/', $file) && file_exists($file)) {
                    // Jika user mencoba mengakses datasiswa.php tapi bukan Admin, alihkan ke profil_siswa.php
                    if ($file === 'datasiswa.php' && isset($row['role']) && $row['role'] !== 'Admin') {
                        $redirect = 'profil_siswa.php';
                    } else {
                        $redirect = $file;
                    }
                }
                unset($_SESSION['last_url']);
            }
            echo '<script>alert("Login berhasil!");window.location="' . $redirect . '";</script>';
            exit;
        } else {
            echo '<script>alert("Password salah!");history.back();</script>';
            exit;
        }
    } else {
        echo '<script>alert("Email tidak ditemukan!");history.back();</script>';
        exit;
    }
}
// fungsi.php
// Semua fungsi CRUD + upload foto

function upload_image($file) {
    if (!$file || !isset($file['name']) || $file['name'] === '') {
        return false; // tidak ada file diupload
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return "ERROR: upload error code " . $file['error'];
    }

    $allowed = ['jpg','jpeg','png','gif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        return "ERROR: Tipe file tidak diizinkan.";
    }

    if ($file['size'] > 2 * 1024 * 1024) { // batas 2MB
        return "ERROR: Ukuran file terlalu besar.";
    }

    $dir = __DIR__ . '/images/';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $newname = time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;

    if (move_uploaded_file($file['tmp_name'], $dir . $newname)) {
        return $newname; // sukses -> return nama file
    } else {
        return "ERROR: Gagal memindahkan file.";
    }
}

function tambah_data($post, $file, $conn) {
    $nisn = mysqli_real_escape_string($conn, $post['nisn'] ?? '');
    $nama = mysqli_real_escape_string($conn, $post['nama_siswa'] ?? '');
    $kelas = mysqli_real_escape_string($conn, $post['kelas'] ?? '');
    $jk = mysqli_real_escape_string($conn, $post['jenis_kelamin'] ?? '');
    $alamat = mysqli_real_escape_string($conn, $post['alamat'] ?? '');

    $foto_nama = '';
    $upload = upload_image($file);
    if ($upload !== false) {
        if (strpos($upload, 'ERROR:') === 0) return $upload; // return pesan error
        $foto_nama = mysqli_real_escape_string($conn, $upload);
    }

    $query = "INSERT INTO tb_informasi_siswa (nisn, nama_siswa, kelas, jenis_kelamin, foto_siswa, alamat)
              VALUES ('$nisn', '$nama', '$kelas', '$jk', '$foto_nama', '$alamat')";

    if (mysqli_query($conn, $query)) return true;
    return "ERROR: " . mysqli_error($conn);
}

function edit_data($post, $file, $conn) {
    $id = intval($post['id_siswa'] ?? 0);
    $nisn = mysqli_real_escape_string($conn, $post['nisn'] ?? '');
    $nama = mysqli_real_escape_string($conn, $post['nama_siswa'] ?? '');
    $kelas = mysqli_real_escape_string($conn, $post['kelas'] ?? '');
    $jk = mysqli_real_escape_string($conn, $post['jenis_kelamin'] ?? '');
    $alamat = mysqli_real_escape_string($conn, $post['alamat'] ?? '');
    $foto_lama = mysqli_real_escape_string($conn, $post['foto_lama'] ?? '');

    $setFoto = "";
    // jika upload baru
    if ($file && isset($file['name']) && $file['name'] !== '') {
        $upload = upload_image($file);
        if ($upload !== false) {
            if (strpos($upload, 'ERROR:') === 0) return $upload;
            // hapus foto lama (jika ada)
            if (!empty($foto_lama) && file_exists(__DIR__ . '/images/' . $foto_lama)) {
                @unlink(__DIR__ . '/images/' . $foto_lama);
            }
            $foto_nama = mysqli_real_escape_string($conn, $upload);
            $setFoto = ", foto_siswa = '$foto_nama'";
        }
    }

    $query = "UPDATE tb_informasi_siswa SET
              nisn = '$nisn',
              nama_siswa = '$nama',
              kelas = '$kelas',
              jenis_kelamin = '$jk'
              $setFoto,
              alamat = '$alamat'
              WHERE id_siswa = $id";

    if (mysqli_query($conn, $query)) return true;
    return "ERROR: " . mysqli_error($conn);
}

function hapus_data($id, $conn) {
    $id = intval($id);
    
    $qr = mysqli_query($conn, "SELECT foto_siswa FROM tb_informasi_siswa WHERE id_siswa = $id");
    if ($qr && mysqli_num_rows($qr) > 0) {
        $row = mysqli_fetch_assoc($qr);
        $foto = $row['foto_siswa'];
        if (!empty($foto) && file_exists(__DIR__ . '/images/' . $foto)) {
            @unlink(__DIR__ . '/images/' . $foto);
        }
    }

    $query = "DELETE FROM tb_informasi_siswa WHERE id_siswa = $id";
    if (mysqli_query($conn, $query)) return true;
    return "ERROR: " . mysqli_error($conn);
}

// Proses register user
if (isset($_GET['act']) && $_GET['act'] === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    include_once 'koneksi.php';
    error_log('Register POST: ' . print_r($_POST, true));
    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $nisn = mysqli_real_escape_string($conn, $_POST['nisn'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $role = mysqli_real_escape_string($conn, $_POST['role'] ?? 'User');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Validasi sederhana
    if ($password !== $confirm) {
        echo '<script>alert("Password dan konfirmasi tidak sama!");history.back();</script>';
        exit;
    }
    if (strlen($password) < 5) {
        echo '<script>alert("Password minimal 5 karakter!");history.back();</script>';
        exit;
    }

    // Hash password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Cek NISN ada di data siswa
    if (!cekNISNExist($nisn, $conn)) {
        echo '<script>alert("NISN tidak ditemukan di data siswa. Silakan hubungi admin atau periksa NISN Anda.");history.back();</script>';
        exit;
    }
    // Cek email sudah terdaftar
    $cek = mysqli_query($conn, "SELECT * FROM tb_user WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        echo '<script>alert("Email sudah terdaftar!");history.back();</script>';
        exit;
    }

    // Simpan user baru
    $q = "INSERT INTO tb_user (name, nisn, email, password, role) VALUES ('$name', '$nisn', '$email', '$hash', '$role')";
    if (mysqli_query($conn, $q)) {
        echo '<script>alert("Registrasi berhasil! Silakan login.");window.location="login.php";</script>';
        exit;
    } else {
        error_log('Register ERROR: ' . mysqli_error($conn));
        echo '<script>alert("Registrasi gagal: '.mysqli_error($conn).'\nSilakan cek kembali data Anda.");history.back();</script>';
        exit;
    }
}
?>
