<?php
require '../config/db.php';
require '../helpers/auth.php';
require_login();

$user = current_user();
$stmt = $conn->prepare("SELECT * FROM books");
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Book Management System</title>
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
            width: 95%;
            margin: auto;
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

        .user-info {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .links {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .btn {
            background: #ff69b4;
            color: white;
            padding: 6px 12px;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            font-size: 0.9rem;
        }

        .btn:hover {
            background: #d63384;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #ff69b4;
            color: white;
            padding: 10px;
        }

        td {
            padding: 8px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #fff0f6;
        }

        td .btn {
            padding: 4px 8px;
            font-size: 0.85rem;
        }
    </style>
</head>

<body>
    <div class="container">

        <h2>Book Management System</h2>

        <div class="user-info">
            Hello, <?= htmlspecialchars($user['full_name']) ?> (<?= htmlspecialchars($user['role']) ?>)
        </div>

        <div class="links">
            <a href="/Book_Management_System/process/process_logout.php" class="btn">Logout</a>
            <a href="add.php" class="btn">+ Add</a>
            <?php if ($user['role'] == 'admin'): ?>
                <a href="list_users.php" class="btn">Manage Users</a>
            <?php endif; ?>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Genre</th>
                <th>Year</th>
                <th>Publisher</th>
                <th>ISBN</th>
                <th>Price</th>
                <th>Action</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['author']) ?></td>
                    <td><?= htmlspecialchars($row['genre']) ?></td>
                    <td><?= htmlspecialchars($row['publication_year']) ?></td>
                    <td><?= htmlspecialchars($row['publisher']) ?></td>
                    <td><?= htmlspecialchars($row['isbn']) ?></td>
                    <td>₱<?= htmlspecialchars($row['price']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn">Edit</a>
                        <?php if ($user['role'] == 'admin'): ?>
                            <a href="/Book_Management_System/process/process_delete.php?id=<?= $row['id'] ?>" class="btn" onclick="return confirm('Are you sure?')">Delete</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>

    </div>
</body>

</html>