<?php
include "koneksi.php";
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';

if ($cari !== '') {
    $cari_aman = mysqli_real_escape_string($koneksi, $cari);
    $query = "SELECT * FROM mahasiswa WHERE nama LIKE '%$cari_aman%' ORDER BY id DESC";
} else {
    $query = "SELECT * FROM mahasiswa ORDER BY id DESC";
}

$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Data Mahasiswa</title>
        <style>
            table {border-collapse: collapse; width: 80%;}
            th, td {border: 1px solid #333; padding: 6px; text-align: left;}
            th {background: #ddd;}
        </style>
    </head> 
    <body>
        <h2>Data Mahasiswa</h2>
        <?php if(isset($_GET["status"])) echo"<p>Data berhasil diubah</p>"; ?>
        <form method="GET" action="">
            <input type="text" name="cari" placeholder="Cari berdasarkan nama..." value="<?php echo htmlspecialchars($cari); ?>">
            <button type="submit">Cari</button>
            <?php if ($cari !== ''): ?>
                <a href="tampil.php"><button type="button">Reset</button></a>
            <?php endif; ?>
        </form>
        <table>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Angkatan</th>
                <th>Email</th>
                <th>Tanggal Lahir</th>
                <th>Aksi</th>
            </tr>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . $row['nim'] . "</td>";
                echo "<td>" . $row['nama'] . "</td>";
                echo "<td>" . $row['jurusan'] . "</td>";
                echo "<td>" . $row['angkatan'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>" . $row['tanggal_lahir'] . "</td>";
                echo "<td><a href='form_ubah.php?id=" . $row['id'] . "'>Edit</a></td>";
                echo "</tr>";
            }
            ?>
        </table>
        <p><a href="form_tambah.php">Tambah Data</a></p>
    </body>
</html>