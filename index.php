<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Grade Portal</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f6f0ff;
            text-align: center;
            padding-top: 120px;
        }

        .card {
            background: white;
            width: 320px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        h2 {
            color: #6f42c1;
        }

        .btn {
            display: block;
            margin: 12px 0;
            padding: 12px;
            text-decoration: none;
            color: white;
            border-radius: 25px;
            font-weight: bold;
        }

        .login {
            background-color: #f06292;
        }

        .register {
            background-color: #8e7dff;
        }

        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>Student Portal</h2>

        <a href="login.php" class="btn login">Login</a>
        <a href="register.php" class="btn register">Register</a>
    </div>

</body>
</html