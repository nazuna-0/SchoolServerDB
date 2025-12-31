<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome to Dashboard 🎉</h2>
<p>You are logged in as: <b><?php echo $_SESSION['student_id']; ?></b></p>

<nav>
    <a href="dashboard.php">Home</a> |
    <a href="logout.php">Logout</a>
</nav>

</body>
</html>
