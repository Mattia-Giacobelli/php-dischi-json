<?php

session_start();

$albums = $_SESSION['albums'] ?? [];

if ($albums != []) {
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
    <div class="container"></div>

    <div class="row row-cols-3 justify-content-between">
        <?php

        // var_dump($albums);

        foreach ($albums as $album) {

            echo "<div class='col my-3'>
                    <div class='card flex-column'>
                        <div class='card-img-top'>
                            <img src='" . $album['cover'] . "' alt=''>
                        </div> ";
            echo "<div class='card-body d-flex flex-column align-items-center'>
                            <h4>" .
                $album['title'] .
                "</h4>
                            <span class='d-block'>" . $album['artist'] . "</span>
                            <span class='d-block'>" . $album['genre'] . "</span>
                            <span class='d-block'>" . $album['year'] . "</span>
                            </div>
                    </div>
                </div>";
        }

        ?>

    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>

</html>