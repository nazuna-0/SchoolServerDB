<?php
require 'db.php'; // Database connection

if (isset($_POST['register'])) {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = $_POST['password'];

    // Hash password for security
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Insert into database
    $stmt = $pdo->prepare("INSERT INTO students (student_id, full_name, password_hash) VALUES (:student_id, :name, :password)");
    if ($stmt->execute(['student_id' => $student_id, 'name' => $name, 'password' => $hashedPassword])) {
        header("Location: login.php"); // Redirect to login after success
        exit();
    } else {
        $error = "Registration failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Register</title>
</head>
<body>
<h2>Register Student</h2>
<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post">
    <label>Student ID</label><br>
    <input type="text" name="student_id" required><br><br>

    <label>Full Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="register">Register</button>
</form>
<p>Already registered? <a href="login.php">Login here</a></p>
</body>
</html>