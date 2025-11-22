<?php 
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header('location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="header">
        <h2>Welcome to your Dashboard, <?php echo $_SESSION['username']; ?></h2>
    </div>
    
    <div class="content">
        <?php if (isset($_SESSION['success'])) : ?>
            <div class="success">
                <?php 
                    echo $_SESSION['success']; 
                    unset($_SESSION['success']);
                ?>
            </div>
        <?php endif ?>
        
        <div class="dashboard-menu">
            <a href="logout.php" class="btn">Logout</a>
        </div>
    </div>
</body>
</html> 