<?php
session_start();

$albumsJSON = file_get_contents('./albums.json');

$albums = json_decode($albumsJSON, true);

//Add the new album

$title = '';
$artist = '';
$cover = '';
$year = 0;
$genre = '';


if (isset($_POST["album"]) && isset($_POST["artist"]) && isset($_POST["cover"]) && isset($_POST["year"]) && isset($_POST["genre"])) {
    $title = $_POST["album"];
    $artist = $_POST["artist"];
    $cover = $_POST["cover"];
    $year = (int) $_POST["year"];
    $genre = $_POST["genre"];

    $albums[] = [
        'title' => $title,
        'artist' => $artist,
        'cover' => $cover,
        'year' => $year,
        'genre' => $genre,
    ];

    $newAlbumsJSON = json_encode($albums);

    file_put_contents('./albums.json', $newAlbumsJSON);
}

$_SESSION['albums'] = $albums;

header('Location: ./index.php');
