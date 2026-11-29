<?php
require_once "koneksi.php";

$id_no = $_POST['id'];

if (!isset($id_no) || !ctype_digit((string) $id_no)) {
    die("ID anggota tidak valid.");
}

$query = "delete from anggota where id = ?";

$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param($stmt, "i", $id_no);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data_anggota.php");
    exit;
} else {
    die("Gagal menghapus data: ".mysqli_stmt_error($stmt));
}
?>