<?php
function cek_data($data){
    if(isset($_GET[$data]) && $_GET[$data] !== ""){
        return $_GET[$data];
    }else{
        return "nodata";
    }
}

$kkm = 78;
$nama  = cek_data('nama');
$nilai = cek_data('nilai');
?>
<html>
    <head>
        <title>Cek Nilai USK</title>
    </head>
    <body>
        <h1>Cek nilai usk</h1>
        <h1>Nama : <?php echo $nama; ?></h1>
        <h1>Nilai : <?php echo $nilai; ?></h1>

        <?php
        if($nilai !== "nodata"){
            if($nilai >= $kkm){
                echo "<h2>Status : <b>LULUS</b></h2>";
            }else{
                echo "<h2>Status : <b>TIDAK LULUS</b></h2>";
            }
        }
        ?>

        <hr>
        <form action="" method="get">
            <label>Nama</label>
            <input type="text" name="nama">
            <br>
            <label>Nilai</label>
            <input type="number" name="nilai">
            <br>
            <input type="submit" value="Cek Nilai">
        </form>
    </body>
</html>
