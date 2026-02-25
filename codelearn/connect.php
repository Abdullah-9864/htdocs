<?php
$host = 'localhost'; // e.g., sqlXXX.infinityfree.com
$user = 'root';
$pass = '';
$dbname = 'codelearn';
$port = 3307;


$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>