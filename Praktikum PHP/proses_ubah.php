<?php
include "koneksi.php";
if($_SERVER["REQUEST_METHOD"]!=="POST") {
    header("Location: form_tambah.php"); exit;
}
$id = (int)$_POST["id"];
$nim =trim($_POST["nim"]);
$nama =trim($_POST["nama"]);
$jurusan =trim($_POST["jurusan"]);
$angkatan =trim($_POST["angkatan"]);
$email =trim($_POST["email"]);
$tanggal_lahir =trim($_POST["tanggal_lahir"]);

if($nim=="" || $nama=="" || $jurusan=="" || $angkatan=="" || $email=="" || $tanggal_lahir=="") {
    die("Semua kolom wajib diisi. <a href='tampil.php'>Kembali</a>");
}
if (!ctype_digit($nim)) {
    die("NIM hanya boleh berisi angka. <a href='form_tambah.php'>Kembali</a>");
}
$sql ="UPDATE mahasiswa SET nim=?, nama=?, jurusan=?, angkatan=?, email=?, tanggal_lahir=? WHERE id=?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "sssissi", $nim, $nama, $jurusan, $angkatan, $email, $tanggal_lahir, $id);

try{
    mysqli_stmt_execute($stmt);
    if (mysqli_stmt_affected_rows($stmt) === 0) {
        echo "Tidak ada perubahan data. <a href='form_ubah.php?id=" . $id . "'>Kembali</a>";
        exit;
    }
    header("Location: tampil.php?status=diubah"); exit;
} catch (mysqli_sql_exception $e) {
   if ($e->getCode() == 1062) {
        echo "NIM sudah dipakai mahasiswa lain. ";
   } else {
        echo "Gagal mengubah data. ";
   }
   echo "<a href='form_ubah.php?id=" . $id . "'>Kembali</a>";
}
?>
