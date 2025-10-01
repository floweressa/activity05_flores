<?php
require_once "book.php";

$bookObj = new Book;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bookObj->title = trim(htmlspecialchars($_POST["title"]));
    $bookObj->author = trim(htmlspecialchars($_POST["author"]));
    $bookObj->genre = trim(htmlspecialchars($_POST["genre"]));
    $bookObj->publication_year = intval($_POST["publication_year"]);
    $bookObj->publisher = trim(htmlspecialchars($_POST["publisher"]));
    $bookObj->copies = intval($_POST["copies"]);

    if ($bookObj->addBook()) {
        header("Location: viewbooks.php");
        exit();
    } else {
        echo "Error saving book.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Add Book</h2>
    <form method="POST">
        <input type="text" name="title" placeholder="Title" required><br><br>
        <input type="text" name="author" placeholder="Author" required><br><br>
        <select name="genre" required>
            <option value="">Select Genre</option>
            <option value="history">History</option>
            <option value="science">Science</option>
            <option value="fiction">Fiction</option>
        </select><br><br>
        <input type="number" name="publication_year" placeholder="Publication Year" required><br><br>
        <input type="text" name="publisher" placeholder="Publisher" required><br><br>
        <input type="number" name="copies" placeholder="Copies" min="1" required><br><br>
        <input type="submit" value="Add book">
    </form>
</div>
<br>
<a href="viewbooks.php">View Books</a>
</body>
</html>
