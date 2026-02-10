<?php

session_start();

$albums = [];

if (isset($_SESSION['albums'])) {
    $albums = $_SESSION['albums'];
}

if ($albums == []) {
    header('Location: ./server.php');
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="./style/style.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <title>Music</title>
</head>

<body>
    <div class="container">

        <div class="d-flex justify-content-center">
            <form action="./server.php" method="POST">
                <div class="mb-3">
                    <label for="album" class="form-label">Album name</label>
                    <input type="text" class="form-control" id="album" name="album" placeholder="Album name">
                </div>
                <div class="mb-3">
                    <label for="artist" class="form-label">Artist</label>
                    <input type="text" class="form-control" id="artist" name="artist" placeholder="Artist name">
                </div>
                <div class="mb-3">
                    <label for="cover" class="form-label">Cover URL</label>
                    <input type="text" class="form-control" id="cover" name="cover" placeholder="Cover URL">
                </div>
                <div class="mb-3">
                    <label for="year" class="form-label">Year</label>
                    <input type="number" class="form-control" id="year" name="year" placeholder="Year" min="1960" max="2026">
                </div>
                <div class="mb-3">
                    <label for="genre" class="form-label">Genre</label>
                    <input type="text" class="form-control" id="genre" name="genre" placeholder="Genre">
                </div>
                <button class="btn btn-primary" type="submit">Aggiungi album</button>
            </form>
        </div>

        <div class="row row-cols-3 justify-content-between">
            <?php

            // var_dump($albums);

            foreach ($albums as $album) {

                echo "<div class='col my-3'>
                    <div class='card flex-column'>
                        <div class='card-img-top'>
                            <img src='" . $album['cover'] . "' alt='album cover'>
                        </div> ";
                echo        "<div class='card-body d-flex flex-column align-items-center'>
                            <h4>" . $album['title'] . "</h4>
                            <span class='d-block'>" . $album['artist'] . "</span>
                            <span class='d-block'>" . $album['genre'] . "</span>
                            <span class='d-block'>" . $album['year'] . "</span>
                        </div>
                    </div>
                </div>";
            }

            ?>

        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>

</html>