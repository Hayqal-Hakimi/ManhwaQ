<?php

    $nama_database = "undiankomik";



    $sambungan = mysqli_connect("localhost", "root", "root", $nama_database);

    if ( !$sambungan ) {

          die("sambungan gagal");

    } 

?>