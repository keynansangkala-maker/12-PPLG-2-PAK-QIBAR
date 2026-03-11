<?php

function angka1(){
    echo 17; //echo berfungsi untuk menampilkan 
}
function angka2(){
    return 17;// return = menjadikan fungsi bernilai
}
function angka3( $data ){
    echo "<br>";
    echo "data ku = ", $data;
}

$umur = 17;
if (angka1() >= 17){
    echo "Dapat KTP";
}else{
    echo "Gak Dapat KTP";
}


angka3("too cool");

?>