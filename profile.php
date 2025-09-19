<?php
session_start();

if (!isset($_SESSION['user'])) {
    echo "No user registered yet. <a href='register.php'>Go back</a>";
    exit();
}

if (isset($_GET['view']) && $_GET['view'] == "details") {
    $user = $_SESSION['user'];
} else {
    echo "Invalid request.";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
</head>
<body>
    <h2>User Profile</h2>
    <p><b>Name:</b> <?php echo $user['name']; ?></p>
    <p><b>Age:</b> <?php echo $user['age']; ?></p>
    <p><b>Email:</b> <?php echo $user['email']; ?></p>

    <a href="register.php">Register another user</a>
</body>
</html>