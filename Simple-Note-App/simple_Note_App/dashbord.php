<?php
session_start();
include 'config.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
}

$user_id = $_SESSION["user_id"];
$result = $conn->query("SELECT * FROM notes WHERE user_id=$user_id ORDER BY updated_at DESC");
?>

<h2>Welcome, <?php echo $_SESSION["username"]; ?>!</h2>
<a href="add_note.php">Add New Note</a> | 
<a href="logout.php">Logout</a>

<h3>Your Notes</h3>
<table border="5" cellpadding="10">
<tr>
  <th>Title</th>
  <th>Content</th>
  <th>Created</th>
  <th>Last Modified</th>
  <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
  <td><?php echo $row["title"]; ?></td>
  <td><?php echo $row["content"]; ?></td>
  <td><?php echo $row["created_at"]; ?></td>
  <td><?php echo $row["updated_at"]; ?></td>
  <td>
    <a href="edit_note.php?id=<?php echo $row['id']; ?>">Edit</a> |
    <a href="delete_note.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this note?')">Delete</a>
  </td>
</tr>
<?php } ?>
</table>
