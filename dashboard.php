<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Dashboard</h2>
<p>Logged in as <b><?php echo $_SESSION['student_id']; ?></b></p>

<a href="logout.php">Logout</a>

</body>
</html>
