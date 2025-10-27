<?php
$servername = "localhost";
$username = "root";
$password = "6257";
$dbname = "note_app_db";

$conn = new mysql($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
