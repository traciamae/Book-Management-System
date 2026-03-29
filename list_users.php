<?php
require '../config/db.php';
require '../helpers/auth.php';
require_login();

$user = current_user();
if ($user['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$stmt = $conn->prepare("SELECT id, full_name, username, role FROM users");
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>

<head>
    <title>User Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial;
        }

        body {
            background: linear-gradient(135deg, #ffe6f2, #fff0f6);
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #d63384;
        }

        .user-card {
            background: #fff0f6;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .user-info {
            font-weight: bold;
            margin-bottom: 10px;
        }

        form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        select,
        input[type="submit"] {
            padding: 6px 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            cursor: pointer;
        }

        input[type="submit"] {
            background: #ff69b4;
            color: white;
            border: none;
        }

        input[type="submit"]:hover {
            background: #d63384;
        }

        select {
            min-width: 100px;
        }

        .you-text {
            font-style: italic;
            color: #555;
        }

        a.btn {
            display: block;
            width: 100%;
            text-align: center;
            background: #ff69b4;
            color: white;
            padding: 10px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 20px;
        }

        a.btn:hover {
            background: #d63384;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>User Management</h2>

        <?php while ($u = $result->fetch_assoc()): ?>
            <div class="user-card">
                <div class="user-info">
                    <?= htmlspecialchars($u['full_name']) ?> (<?= htmlspecialchars($u['username']) ?>) - <?= htmlspecialchars($u['role']) ?>
                </div>

                <?php if ($u['id'] != $user['id']): ?>
                    <form method="POST" action="/Book_Management_System/process/process_update.php">
                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                        <select name="role">
                            <option value="staff" <?= $u['role'] == 'staff' ? 'selected' : '' ?>>Staff</option>
                            <option value="admin" <?= $u['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                        <input type="submit" value="Update">
                    </form>
                <?php else: ?>
                    <span class="you-text">(You)</span>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>

        <a href="index.php" class="btn">Back</a>
    </div>
</body>

</html>