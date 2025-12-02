<?php 
    // connect to database
   $db = mysqli_connect("localhost", "thaibao", "Th@ib@o0309", "job_posting");

   if (!$db){
    echo 'connection error: ' . mysqli_connect_error();
    // die("". mysqli_connect_error());
   }

   // print_r($db);
