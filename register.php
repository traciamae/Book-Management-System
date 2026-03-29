<?php
require '../helpers/session.php';
if (session_get('user')) header('Location: /Book_Management_System/pages/index.php');
?>
<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial;
        }

        body {
            background: linear-gradient(135deg, #ffe6f2, #fff0f6);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 400px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #d63384;
        }

        label {
            display: block;
            margin-top: 12px;
            color: #d63384;
        }

        input {
            width: 100%;
            padding: 8px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-top: 5px;
        }

        input[type="submit"] {
            margin-top: 15px;
            background: #ff69b4;
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #d63384;
        }

        .btn {
            display: block;
            margin: 15px auto 0;
            background: #ff69b4;
            color: white;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
        }

        .error {
            background: #ffe0e0;
            color: #b30000;
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Register</h2>

        <?php if (isset($_GET['error'])): ?>
            <p class="error"><?= htmlspecialchars($_GET['error']) ?></p>
        <?php endif; ?>

        <form method="POST" action="/Book_Management_System/process/process_register.php">
            <label>Full Name</label>
            <input type="text" name="full_name" required>

            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>

            <input type="submit" value="Register">
        </form>

        <a href="login.php" class="btn">Login</a>
    </div>
</body>

</html>