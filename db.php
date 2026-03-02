<?php
// db.php

if (!isset($conn)) {
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'studentdb';

    $conn = mysqli_connect($host, $username, $password, $dbname);
}

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>