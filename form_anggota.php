<?php
$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Pendaftaran Anggota</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], input[type="email"], select, textarea { width: 320px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32; padding: 10px; width: 320px; }
    </style>
</head>
<body>
    <h1>Form Pendaftaran Anggota Perpustakaan</h1>
    <?php if ($status === "sukses") { ?>
        <p class="sukses">Data anggota berhasil disimpan.</p>
    <?php } ?>

    <a href="data_anggota.php">
        <button type="submit">Lihat Data Anggota</button>
    </a>

    <form action="proses_anggota.php" method="post">
        <label for="no_anggota">Nomor Anggota</label><br>
        <input type="text" id="no_anggota" name="no_anggota" maxlength="15"><br>

        <label for="nama_lengkap">Nama Lengkap</label><br>
        <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100"><br>

        <label for="email">Email</label><br>
        <input type="email" id="email" name="email" maxlength="100"><br>

        <label for="no_hp">Nomor HP</label><br>
        <input type="text" id="no_hp" name="no_hp" minlength="10" maxlength="13"><br>

        <label for="jenis_anggota">Jenis Anggota</label><br>
        <select name="jenis_anggota" id="jenis_anggota">
            <option value="">-- Pilih Jenis Anggota --</option>
            <option value="Mahasiswa">Mahasiswa</option>
            <option value="Dosen">Dosen</option>
            <option value="Tenaga Kependidikan">Tenaga Kependidikan</option>
        </select><br>

        <label for="alamat">Alamat</label><br>
        <textarea name="alamat" id="alamat" rows="4"></textarea><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>