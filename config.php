<?php

$host = "localhost";
$username = "root";
$password = "Akshith@2007";
$database = "blog";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

?>