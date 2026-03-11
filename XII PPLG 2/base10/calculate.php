<?php

$c = $f = $k = $r = 0;

function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == NULL){
            return 0;
        }else{
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}

function cel_conv($cel){
    // global = memanggil apapun dari luar fungsi
    global $c,$f,$k,$r;
    $c = $cel;
    $f = ($cel * 9/5) + 32;
    $k = $cel + 273.15;
    $r = $cel * 4/5;
}

$dor = cek_data("dor");

if($dor == "celci"){
    cel_conv(cek_data("celcius"));
}


?>