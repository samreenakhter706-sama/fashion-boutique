<?php
$servername = "localhost";
$username = "root";                     
$password = "";                         
$dbname = "fashion_boutique";

$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Test message (optional)
echo "Database Connected Successfully";
?>