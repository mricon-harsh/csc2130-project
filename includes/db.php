<?php
// includes/db.php
// This file connects PHP to the MySQL database (XAMPP).
// Every page loads it through functions.php.

$host     = "localhost";   // XAMPP runs MySQL on your own computer
$user     = "root";        // default XAMPP username
$password = "";            // default XAMPP password is empty
$database = "nestora";     // the database we create with database/nestora.sql

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
