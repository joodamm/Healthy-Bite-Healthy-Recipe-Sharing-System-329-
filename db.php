<?php

$host = "localhost";
$dbusername = "root";
$dbpassword = "root"; 
$dbname = "healthybite_db";


$conn = new mysqli($host, $dbusername, $dbpassword, $dbname, 8889);

// Create the database connection
$conn = new mysqli($host, $dbusername, $dbpassword, $dbname, 8889);

// Check the connection
if ($conn->connect_error) {
    die("error: " . $conn->connect_error);
} 