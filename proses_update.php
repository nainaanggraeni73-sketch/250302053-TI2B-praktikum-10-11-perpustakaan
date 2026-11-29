<?php
require_once "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: data_anggota.php");
    exit;
}

$id = $_POST['id'] ?? '';
$no_anggota = trim($_POST['no_anggota'] ?? '');
$nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$jenis_anggota = trim($_POST['jenis_anggota'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');


if (!ctype_digit((string) $id) || $id == '') {
    die("ID anggota tidak valid.");
}

if (
    $no_anggota == '' ||
    $nama_lengkap == '' ||
    $email == '' ||
    $no_hp == '' ||
    $alamat == '' ||
    $jenis_anggota == ''
) {
    die("Semua data harus diisi.");
}

$query = "update anggota set
            no_anggota = '$no_anggota',
            nama_lengkap = '$nama_lengkap',
            email = '$email',
            no_hp = '$no_hp',
            alamat = '$alamat',
            jenis_anggota = '$jenis_anggota'
            where id = '$id'";

if (mysqli_query($koneksi, $query)) {
    header("Location: data_anggota.php");
    exit;
} else {
    die("Gagal mengubah data : " . mysqli_error($koneksi));
}
?>