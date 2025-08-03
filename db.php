<?php
$host = "localhost";
$user = "likpeogu1";      // CODD username
$pass = "likpeogu1";      // CODD password
$dbname = "likpeogu1";    // Database name is usually same as username

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
