<?php
$servername = "localhost";
    $username = "web";
    $password = "1234";
    $dbname = "productos";


    $conn = new mysqli($servername, $username, $password, $dbname);


    if ($conn->connect_error) {
   	   die("Connection failed: " . $conn->connect_error);
    }
    //echo "Connected successfully";
    ?>
