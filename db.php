<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "e-cart";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Sirf testing ke liye (baad mein ise mita dena)
// echo "Database Connected Successfully!"; 
?>