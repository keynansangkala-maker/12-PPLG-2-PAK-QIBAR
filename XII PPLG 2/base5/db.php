<?php

$db = mysqli_connect(
    "localhost", // hostingname
    "root", // username
    "root", // password
    "XII PPLG 2", // db name
);

if ($db->connect_errno == 0){
    return "Database Terkoneksi";
}else{
    return "Database tidak Terkoneksi"
}
$a = 10;
var_dump($db);

?>