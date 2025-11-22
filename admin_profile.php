<!-- filepath: c:\xampp\htdocs\MyResume\admin_profile.php -->
<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
// optionally: check if the user is admin

require_once 'db_connect.php';
include 'server.php';



// Fetch user profile data
$stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
$stmt->bindParam(':username', $_SESSION['username']);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Profile</title>
</head>
<body>
  <h1>Profile of <?php echo htmlspecialchars($user['username']); ?></h1>
  <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
  <a href="admin.php">Back to Dashboard</a>
</body>
</html> 