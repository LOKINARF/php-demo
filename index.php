<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>
    <h2>Welcome to the Lab Activity</h2>

    <?php if (isset($_SESSION['user'])): ?>
        <p>Hello, <b><?php echo $_SESSION['user']['name']; ?></b>! 
           <a href="profile.php?view=details">Go to Profile</a> | 
           <a href="logout.php">Logout</a>
        </p>
    <?php else: ?>
        <p>No user logged in.</p>
        <a href="register.php">Register Here</a>
    <?php endif; ?>
</body>
</html>
