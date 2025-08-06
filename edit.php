<?php
include 'db.php';

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM books WHERE id=$id");
$row = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $description = $_POST['description'];
    $published_date = $_POST['published_date'];

    $conn->query("UPDATE books SET title='$title', author='$author', description='$description', published_date='$published_date' WHERE id=$id");
    header("Location: view.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Book</h2>
    <form method="post">
        <input class="form-control mb-2" name="title" value="<?= $row['title'] ?>">
        <input class="form-control mb-2" name="author" value="<?= $row['author'] ?>">
        <textarea class="form-control mb-2" name="description"><?= $row['description'] ?></textarea>
        <input class="form-control mb-2" name="published_date" value="<?= $row['published_date'] ?>">
        <button class="btn btn-success">Update</button>
    </form>
</div>
</body>
</html>
