<?php
$host = "localhost";
$username = "dg230154597";
$password = "44RpXPPMHuCBlXP4K4kcEvJm3";
$database = "dg230154597_astoncv";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed.");
}

if (!$conn->set_charset("utf8mb4")) {
    die("Error setting database character set.");
}
?>