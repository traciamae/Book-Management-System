<?php
require '../config/db.php';
require '../helpers/auth.php';
require_login();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars(trim($_POST['title']));
    $author = htmlspecialchars(trim($_POST['author']));
    $genre = htmlspecialchars(trim($_POST['genre']));
    $year = trim($_POST['publication_year']);
    $publisher = htmlspecialchars(trim($_POST['publisher']));
    $isbn = trim($_POST['isbn']);
    $price = trim($_POST['price']);

    if (!$title) $errors[] = "Title cannot be empty.";
    if (!$author) $errors[] = "Author cannot be empty.";
    if (!$genre) $errors[] = "Genre cannot be empty.";
    if (!$publisher) $errors[] = "Publisher cannot be empty.";
    if (!is_numeric($year) || $year < 1000 || $year > date("Y")) $errors[] = "Publication year must be valid.";
    if (!is_numeric($price) || $price < 0) $errors[] = "Price must be a valid number.";
    if (!preg_match("/^\d{10}(\d{3})?$/", $isbn)) $errors[] = "ISBN must be 10 or 13 digits.";

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM books WHERE isbn=?");
        $stmt->bind_param("s", $isbn);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) $errors[] = "ISBN already exists.";
        $stmt->close();
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO books (title, author, genre, publication_year, publisher, isbn, price)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssissd", $title, $author, $genre, $year, $publisher, $isbn, $price);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php?msg=Book added successfully");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Book</title>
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
            margin-bottom: 20px;
            color: #d63384;
        }

        label {
            display: block;
            margin-top: 15px;
            color: #d63384;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 8px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-top: 5px;
        }

        input:focus {
            border-color: #ff69b4;
            outline: none;
        }

        input[type="submit"] {
            margin-top: 20px;
            background: #ff69b4;
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #d63384;
        }

        .error {
            background: #ffe0e0;
            color: #b30000;
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .btn {
            display: inline-block;
            margin-top: 15px;
            background: #ff69b4;
            color: white;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
        }

        a.btn {
            display: block;
            width: 100%;
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Add New Book</h2>

        <?php foreach ($errors as $e): ?>
            <p class="error"><?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>

        <form method="POST">
            <label>Title</label>
            <input type="text" name="title" value="<?= $_POST['title'] ?? '' ?>" required>

            <label>Author</label>
            <input type="text" name="author" value="<?= $_POST['author'] ?? '' ?>" required>

            <label>Genre</label>
            <input type="text" name="genre" value="<?= $_POST['genre'] ?? '' ?>" required>

            <label>Publication Year</label>
            <input type="number" name="publication_year" value="<?= $_POST['publication_year'] ?? '' ?>" required>

            <label>Publisher</label>
            <input type="text" name="publisher" value="<?= $_POST['publisher'] ?? '' ?>" required>

            <label>ISBN</label>
            <input type="text" name="isbn" value="<?= $_POST['isbn'] ?? '' ?>" required>

            <label>Price</label>
            <input type="number" step="0.01" name="price" value="<?= $_POST['price'] ?? '' ?>" required>

            <input type="submit" value="Save">
        </form>

        <a href="index.php" class="btn">Back</a>
    </div>

</body>

</html>