<?php

$host = "sql305.infinityfree.com";
$username = "if0_42026577";
$password = "Qr4eib2VaQQwNsT";
$database = "if0_42026577_watchnext_final";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

?>