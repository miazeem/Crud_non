<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "crud_non_statment";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
