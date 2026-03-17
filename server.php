<?php

// Controllo se il form è stato inviato
if($_POST['title'] && $_POST['artist'] && $_POST['release'] && $_POST['cover'] && $_POST['genre']) {
    
    // Recupero i dati inviati dal form
    $title = $_POST['title'];
    $artist = $_POST['artist'];
    $release = $_POST['release'];
    $cover = $_POST['cover'];
    $genre = $_POST['genre'];

    // Recupero i dati attualmente presenti nel file json
    $disks_json = file_get_contents('./disks.json');
    $disks = json_decode($disks_json, true);

    // Aggiungo il nuovo album all'array
    $disks[] = [
        'title' => $title,
        'artist' => $artist,
        'release' => $release,
        'cover' => $cover,
        'genre' => $genre,
    ];

    // Converto l'array in json
    $disks_json = json_encode($disks);

    // Sovrascrivo il file json con i nuovi dati
    file_put_contents('./disks.json', $disks_json);

    // Reindirizzo alla home
    header('Location: ./index.php');

} else {
    // Se non sono stati inviati tutti i dati, reindirizzo alla home
    header('Location: ./index.php');
}