<?php
require_once "book.php";

$bookObj = new Book();

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$book = $bookObj->fetchBook($id);

if (!$book) {
    die("Book not found.");
}

$title = $book["title"];
$author = $book["author"];
$genre = $book["genre"];
$publication_year = $book["publication_year"];
$publisher = $book["publisher"];
$copies = $book["copies"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bookObj->title = trim(htmlspecialchars($_POST["title"]));
    $bookObj->author = trim(htmlspecialchars($_POST["author"]));
    $bookObj->genre = trim(htmlspecialchars($_POST["genre"]));
    $bookObj->publication_year = intval($_POST["publication_year"]);
    $bookObj->publisher = trim(htmlspecialchars($_POST["publisher"]));
    $bookObj->copies = intval($_POST["copies"]);

    if ($bookObj->editBook($id)) {
        header("Location: viewbooks.php");
        exit();
    } else {
        echo "Error updating book.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Edit Book</h2>
    <form method="POST">
        <input type="text" name="title" value="<?= htmlspecialchars($title) ?>" required><br><br>
        <input type="text" name="author" value="<?= htmlspecialchars($author) ?>" required><br><br>
        <select name="genre" required>
            <option value="history" <?= ($genre=="history")?"selected":"" ?>>History</option>
            <option value="science" <?= ($genre=="science")?"selected":"" ?>>Science</option>
            <option value="fiction" <?= ($genre=="fiction")?"selected":"" ?>>Fiction</option>
        </select><br><br>
        <input type="number" name="publication_year" value="<?= htmlspecialchars($publication_year) ?>" required><br><br>
        <input type="text" name="publisher" value="<?= htmlspecialchars($publisher) ?>" required><br><br>
        <input type="number" name="copies" value="<?= htmlspecialchars($copies) ?>" min="1" required><br><br>
        <input type="submit" value="Update Book">
    </form>
</div>
<br>
<a href="viewbooks.php">Back to Books</a>
</body>
</html>
