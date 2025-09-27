<?php
// proses.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "koneksi.php";
include "fungsi.php";


// Tangani POST (tambah / edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {
    if ($_POST['aksi'] === 'add') {
        $result = tambah_data($_POST, isset($_FILES['foto_siswa']) ? $_FILES['foto_siswa'] : null, $conn);
        if ($result === true) {
            header("Location: datasiswa.php");
            exit;
        } else {
            echo $result; // tampilkan pesan error
            exit;
        }
    }

    if ($_POST['aksi'] === 'edit') {
        $result = edit_data($_POST, isset($_FILES['foto_siswa']) ? $_FILES['foto_siswa'] : null, $conn);
        if ($result === true) {
            header("Location: datasiswa.php");
            exit;
        } else {
            echo $result;
            exit;
        }
    }
}

// Tangani hapus (GET)
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $result = hapus_data($id, $conn);
    if ($result === true) {
        header("Location: datasiswa.php");
        exit;
    } else {
        echo $result;
        exit;
    }
}
?>
