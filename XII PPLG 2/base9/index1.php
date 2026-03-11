<?php

function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == NULL){
            return 0;
        }else{
            $_GET[$data];
        }
    }else{
        return 0;
    }
}

?>

<html>
    <head>
        <body>
            <h1>Angka 1 =</h1>
            <h1>Angka 2 =</h1>
            <h1>Hasil = </h1>
            <form action="" method="get">
                <label>Angka1</label>
                <input type="text" name="angka1">
                <br>
                <label>Angka2</label>
                <input type="number" name="angka2">
                <br>
                <input type="submit" value="Tambah">
            </form>
        </body>
    </head>
</html>