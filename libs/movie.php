<?php
function getMovies(PDO $pdo):array
{
    $query = $pdo->prepare("SELECT * FROM movie");
    $query->execute();
    $movies = $query->fetchAll(PDO::FETCH_ASSOC);

    return $movies;
}

function getMovieByIndex(PDO $pdo, int $index):array 
{
    $movies = getMovies($pdo);
    return $movies[$index] ?? null;
}
