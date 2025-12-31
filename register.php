<?php
// connect database
$host = "localhost";
$user = "np03cs4a240356";
$pass = "hQdn3h3vZA";
$db   = "np03cs4a240356";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// when form is submitted
if (isset($_POST['register'])) {

    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = $_POST['password'];

    // hash password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // prepared insert
    $stmt = $conn->prepare(
        "INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $student_id, $name, $hashedPassword);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        $error = "Student ID already exists!";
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

<?php
if (isset($error)) {
    echo "<p style='color:red;'>$error</p>";
}
?>

<form method="post">

    <label>Student ID</label><br>
    <input type="text" name="student_id" required><br><br>

    <label>Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="register">Register</button>

</form>

<p>
    Already registered?
    <a href="login.php">Login here</a>
</p>

</body>
</html>
