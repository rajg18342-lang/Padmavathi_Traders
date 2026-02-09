<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "pattasu_db"; // Ingaiyum
$port = 3307;

// Database name correct-ah ulla pogudha nu check pannunga
$conn = mysqli_connect($host, $user, $pass, $dbname, $port);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>