<?php
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $db   = 'db_informasi_siswa';
    
      $conn = mysqli_connect('localhost','root','','db_informasi_siswa');
      if($conn) {
         //echo "Koneksi Berhasil";
      }


   mysqli_select_db($conn, $db);

// Fungsi untuk cek apakah NISN ada di tb_informasi_siswa
function cekNISNExist($nisn, $conn) {
    $nisn = mysqli_real_escape_string($conn, $nisn);
    $q = mysqli_query($conn, "SELECT 1 FROM tb_informasi_siswa WHERE nisn='$nisn' LIMIT 1");
    return mysqli_num_rows($q) > 0;
}

?>

