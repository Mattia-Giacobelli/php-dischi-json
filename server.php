<?php
session_start();

$albumsJSON = file_get_contents('./albums.json');

$albums = json_decode($albumsJSON, true);

$_SESSION['albums'] = $albums;

header('Location: ./index.php');
