<?php

$host="sql200.infinityfree.com";

$username="if0_42455680";

$password="DWQVvFEwVd";

$database="if0_42455680_carworkshop";


$conn=mysqli_connect(
    $host,
    $username,
    $password,
    $database
);


if(!$conn){

    die("Database Connection Failed: ".mysqli_connect_error());

}

?>