<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "barredo";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("<div class='alert alert-danger'>Connection failed: " . $conn->connect_error . "</div>");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';

  switch ($action) {
    case 'insert':
      $username = $_POST['username'];
      $fullname = $_POST['fullname'];
      $email = $_POST['email'];
      $sql = "INSERT INTO tbl_users (username, fullname, email) VALUES ('$username', '$fullname', '$email')";
      echo $conn->query($sql)
        ? "<div class='alert alert-success'>✅ User added successfully!</div>"
        : "<div class='alert alert-danger'>❌ Error: {$conn->error}</div>";
      break;

    case 'update':
      $username = $_POST['username'];
      $fullname = $_POST['fullname'];
      $email = $_POST['email'];
      $sql = "UPDATE tbl_users SET fullname='$fullname', email='$email' WHERE username='$username'";
      echo $conn->query($sql)
        ? "<div class='alert alert-warning'>✅ User updated successfully!</div>"
        : "<div class='alert alert-danger'>❌ Error: {$conn->error}</div>";
      break;

    case 'delete':
      $username = $_POST['username'];
      $sql = "DELETE FROM tbl_users WHERE username='$username'";
      echo $conn->query($sql)
        ? "<div class='alert alert-danger'>🗑️ User deleted successfully!</div>"
        : "<div class='alert alert-danger'>❌ Error: {$conn->error}</div>";
      break;

    case 'select':
      $result = $conn->query("SELECT * FROM tbl_users");
      if ($result->num_rows > 0) {
        echo "<table class='table table-striped table-hover mt-3'>
                <thead class='table-dark'>
                  <tr><th>ID</th><th>Username</th><th>Full Name</th><th>Email</th></tr>
                </thead><tbody>";
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$row['id']}</td>
                  <td>{$row['username']}</td>
                  <td>{$row['fullname']}</td>
                  <td>{$row['email']}</td>
                </tr>";
        }
        echo "</tbody></table>";
      } else {
        echo "<div class='alert alert-info'>No users found.</div>";
      }
      break;

    default:
      echo "<div class='alert alert-warning'>⚠️ Invalid action.</div>";
      break;
  }
}

$conn->close();
?>
