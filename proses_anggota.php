<?php
//1. Memeriksa metode pengiriman
if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: form_anggota.php");
    exit;
}

// 2. Mengambil data dari form
$no_anggota = isset($_POST["no_anggota"]) ? trim($_POST["no_anggota"]) : "";
$nama_lengkap = isset($_POST["nama_lengkap"]) ? trim($_POST["nama_lengkap"]) : "";
$email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
$no_hp = isset($_POST["no_hp"]) ? trim($_POST["no_hp"]) : "";
$jenis_anggota = isset($_POST["jenis_anggota"]) ? trim($_POST["jenis_anggota"]) : "";
$alamat = isset($_POST["alamat"]) ? trim($_POST["alamat"]) : "";

// 3. Menyiapkan array untuk meanmpung pesan kesalahan
$errors = [];

// 4. Validasi Nomor Anggota
if (empty($no_anggota)) {
    $errors[] = "Nomor anggota wanjib diisi.";
} elseif (!ctype_digit($no_anggota)) {
    $errors[] = "Nomor anggota hanya boleh berisi angka.";
} elseif (strlen($no_anggota) > 15) {
    $errors[] = "Nomor anggota maksimal 15 digit.";
}

// 5. Validasi Nama Lengkap
if (empty($nama_lengkap)) {
    $errors[] = "Nama lengkap wajib diisi.";
} elseif (strlen($nama_lengkap) > 100) {
    $errors[] = "Nama Lengkap maksimal 100 karakter.";
}

// 6. Validasi email
if (empty($email)) {
    $errors[] = "Email wajib diisi.";
} elseif (strlen($email) > 100) {
    $errors[] = "Email maksimal 100 karakter.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
}

// 7. Validasi nomor hp
if (empty($no_hp)) {
    $errors[] = "Nomor HP wajib diisi.";
} elseif (!ctype_digit($no_hp)) {
    $errors[] = "Nomor HP hanya boleh berisi angka.";
} elseif (strlen($no_hp) < 10 || strlen($no_hp) > 13) {
    $errors[] = "Nomor HP harus terdiri dari 10 sampai 13 digit.";
}

// 7. Validasi jenis anggota
$pilihan_anggota = ["Mahasiswa", "Dosen", "Tenaga Kependidikan"];

if (empty($jenis_anggota)) {
    $errors[] = "Jenis anggota wajib dipilih.";
} elseif (!in_array($jenis_anggota, $pilihan_anggota, true)) {
    $errors[] = "Pilihan jenis anggota tidak valid.";
}

// 8. Validasi alamat
if (empty($alamat)) {
    $errors[] = "Alamat wajib diisi.";
}

// Jika tidak ada kesalahan, simpan data ke database
if (empty($errors)) {
    require_once "koneksi.php";

    $sql = "INSERT INTO anggota
            (no_anggota, nama_lengkap, email, no_hp, jenis_anggota, alamat)
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt, "ssssss", $no_anggota, $nama_lengkap, $email, $no_hp, $jenis_anggota, $alamat
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);

            header("Location: form_anggota.php?status=sukses");
            exit;
        } 
    } else {
        $errors[] = "Data gagal disimpan: " . mysqli_stmt_error($stmt);
    }

    mysqli_close($koneksi);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pendaftaran</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        .gagal { background: #fdecea; border-left: 5px solid #c0392b; padding: 10px; }
    </style>
</head>
<body>
    <?php if (!empty($errors)) { ?>

        <h1>Data Tidak Valid</h1>
        <p class="gagal">Data belum dapat disimpan. Perbaiki kesalahan : </p>
        <ul>
            <?php foreach ($errors as $pesan) { ?>
            <li><?php echo htmlspecialchars($pesan); ?></li>
            <?php } ?>
        </ul>
    <?php } else { ?>
        <h1>Data Gagal Disimpan</h1>
        <p class="gagal">Terjadi kesalahan saat menyimpan data ke database.</p>
        <p>Pesan dari MySQL: <?php echo htmlspecialchars($pesan_db); ?></p>
    <?php } ?>

    <p><a href="javascript:history.back()">Kembali dan perbaiki data</a></p>
</body>
</html>