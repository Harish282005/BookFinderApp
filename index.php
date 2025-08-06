<!DOCTYPE html>
<html lang="en">
<head>
    <title>Book Finder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center mb-4"> Book Finder App</h2>
    <form method="get" class="d-flex mb-4">
        <input type="text" name="q" class="form-control me-2" placeholder="Search for books..." required>
        <button class="btn btn-primary" type="submit">Search</button>
    </form>

    <?php
    if (isset($_GET['q'])) {
        $query = urlencode($_GET['q']);
        $apiUrl = "https://www.googleapis.com/books/v1/volumes?q={$query}";
        $response = file_get_contents($apiUrl);
        $data = json_decode($response, true);

        if (isset($data['items'])) {
            echo '<div class="row">';
            foreach ($data['items'] as $item) {
                $volume = $item['volumeInfo'];
                $title = $volume['title'] ?? 'N/A';
                $authors = implode(', ', $volume['authors'] ?? []);
                $description = $volume['description'] ?? 'No description';
                $publishedDate = $volume['publishedDate'] ?? 'Unknown';
                echo "
                <div class='col-md-4'>
                    <div class='card mb-3'>
                        <div class='card-body'>
                            <h5 class='card-title'>{$title}</h5>
                            <h6 class='card-subtitle mb-2 text-muted'>{$authors}</h6>
                            <p class='card-text'>" . substr($description, 0, 100) . "...</p>
                            <small>Published: {$publishedDate}</small>
                            <form method='post' action='add.php'>
                                <input type='hidden' name='title' value='".htmlspecialchars($title, ENT_QUOTES)."'>
                                <input type='hidden' name='author' value='".htmlspecialchars($authors, ENT_QUOTES)."'>
                                <input type='hidden' name='description' value='".htmlspecialchars($description, ENT_QUOTES)."'>
                                <input type='hidden' name='published_date' value='{$publishedDate}'>
                                <button class='btn btn-success btn-sm mt-2'>Save</button>
                            </form>
                        </div>
                    </div>
                </div>";
            }
            echo '</div>';
        } else {
            echo "<p>No books found.</p>";
        }
    }
    ?>

    <a href="view.php" class="btn btn-secondary mt-4">📘 View Saved Books</a>
</div>
</body>
</html>
