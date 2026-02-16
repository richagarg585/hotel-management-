<?php
$host = "localhost";
$user = "root";
$pass = "W7301@jqir#"; // 👈 yahan apna MySQL password daalo
$db   = "hotel";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
