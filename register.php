<?php
session_start();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['user'] = [
        "name" => $_POST['name'],
        "age" => $_POST['age'],
        "email" => $_POST['email']
    ];
    // Redirect with GET parameter
    header("Location: profile.php?view=details");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
</head>
<body>
    <h2>Register</h2>
    <form method="POST" action="register.php">
        <label>Name:</label>
        <input type="text" name="name" required><br><br>
        
        <label>Age:</label>
        <input type="number" name="age" required><br><br>
        
        <label>Email:</label>
        <input type="email" name="email" required><br><br>
        
        <button type="submit">Submit</button>
    </form>
</body>
</html>