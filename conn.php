<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "kutkut_db";

$conn = new mysqli($servername, $username, $password, $database, 3306);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>