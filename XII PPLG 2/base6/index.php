<!-- Pengolahan Data -->
<?php
include 'db.php'; //disertakan

$data = mysqli_query(
    $db,
    "SELECT * FROM jadwal"
);
?> 
<!-- Pengolahan Data -->
 <!-- Tampilan -->
  <!-- Tampilan -->
<html>
    <head>
        <title>Guru favorit</title>
    </head>
    <body>
        <h1>>List Guru Favorit</h1>
        <a href="tambah_guru.php">Tambah</a>
        <table>
        <?php
        foreach($data as $x){
            ?>
            <tr>
                <th>No</th>
                <th>Mata Pelajaran</th>
                <th>Nama Guru</th>
                <th>Hari</th>
            </tr>
            <?php
            // echo $x['no'];
            // echo $x['mata_pelajaran'];
            // echo $x['nama_guru'];
            // echo $x['hari'];
        };
        ?>
        </table>
    </body>
</html>