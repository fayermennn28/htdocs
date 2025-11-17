<?php
$host = "localhost";
$user = "root";
$pass = ""; // ganti jika ada password
$dbname = "biodata_db"; // ganti dengan nama database

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>
