<?php
include "koneksi.php";
$query = "SELECT * FROM  matakuliah ORDER BY semester ASC, kode_mk ASC";
$result = mysqli_query($koneksi, $query);
$query_sks = "SELECT SUM(sks) AS total_sks FROM matakuliah";
$result_sks = mysqli_query($koneksi, $query_sks);
$data_sks = mysqli_fetch_assoc($result_sks);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Data Mata Kuliah</title>
        <style>
            table {border-collapse: collapse; width: 100%;}
            th, td {border: 1px solid #333333; padding: 6px; text-align: left;}
            th {background: #f5a5a5;}
        </style>
    </head>
    <body>
        <h2>Data Mata Kuliah</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Kode MK</th>
                <th>Nama MK</th>
                <th>SKS</th>
                <th>Semester</th>
                <th>Dosen Pengampu</th>
            </tr>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . $row['kode_mk'] . "</td>";
                echo "<td>" . $row['nama_mk'] . "</td>";
                echo "<td>" . $row['sks'] . "</td>";
                echo "<td>" . $row['semester'] . "</td>";
                echo "<td>" . $row['dosen_pengampu'] . "</td>";
                echo "</tr>";
            }
            ?>
            </table>
        <p>Total: <?php echo $data_sks['total_sks']; ?> sks</p>
    </body>
</html>