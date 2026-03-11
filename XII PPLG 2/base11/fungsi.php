<?php

function db(){
   $koneksi = mysqli_connect(
        "localhost",
        "root",
        "",
        "XII_PPLG_2",
   );
   if ($koneksi->connect_errno == 1){
      return $koneksi->connect_error;
   }else{
      return $koneksi;
   }
}

function tampil() {
   $query = "SELECT * FROM sayur";
   mysqli_query(db(), $query);
   return $data;
}

?>