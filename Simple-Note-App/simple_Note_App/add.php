<?php
session_start();
include 'config.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $content = $_POST["content"];
    $user_id = $_SESSION["user_id"];

    $sql = "INSERT INTO notes (user_id, title, content) VALUES ('$user_id', '$title', '$content')";
    $conn->query($sql);
    header("Location: dashboard.php");
}
?>

<h2>Add New Note</h2>
<form method="post">
  Title: <input type="text" name="title" required><br><br>
  Content: <textarea name="content" rows="5" cols="40" required></textarea><br><br>
  <button type="submit">Save Note</button>
</form>
