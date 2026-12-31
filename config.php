<?php
session_start();

// Database Configuration
$host = "localhost";
$user = "root";
$password = "";
$database = "ppdbonline";

// Create Connection
$conn = mysqli_connect($host, $user, $password, $database);

// Check Connection
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Base URL
$base_url = "http://localhost/ppdbonline/";

// Sanitize Input Function
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to generate registration number
function generate_no_pendaftaran() {
    return "PPDB25-" . strtoupper(substr(uniqid(), -6));
}
?>