<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "hospital_db";
$port = 3307;

$conn = mysqli_connect($host, $username, $password, $database,$port);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
else
    echo "Database Connection Established Successfully..!!";

?>