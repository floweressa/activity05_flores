<?php
require_once "book.php";

$bookObj = new Book();

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

if ($id > 0) {
    if ($bookObj->deleteBook($id)) {
        header("Location: viewbooks.php");
        exit();
    } else {
        echo "Error deleting book.";
    }
} else {
    echo "Invalid Book ID.";
}
?>
