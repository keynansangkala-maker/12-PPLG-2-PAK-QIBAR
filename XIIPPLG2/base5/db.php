<?php

mysqli_connect(
    'localhost',
    (root),
    (root),
    'xii_pplg2'
);

if ($db->connect_errno == 0){
    return "Database Terkoneksi";
}else
    return "Database tidak Terkoneksi"


?>