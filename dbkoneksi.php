<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "keuangan";

$host1 = "192.168.7.5";
$user1 = "simpel";
$pass1 = "simpel";
$dbname1 = "keuangan";

$conn = new mysqli($host1, $user1, $pass1, $dbname1);
if ($conn->connect_error) {
    die('Error: (' . $conn->connect_error . ') ' . $conn->connect_error);
}

?>
