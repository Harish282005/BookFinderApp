<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $author = $conn->real_escape_string($_POST['author']);
    $description = $conn->real_escape_string($_POST['description']);
    $published_date = $conn->real_escape_string($_POST['published_date']);

    $sql = "INSERT INTO books (title, author, description, published_date) 
            VALUES ('$title', '$author', '$description', '$published_date')";

    if ($conn->query($sql)) {
        header("Location: view.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
