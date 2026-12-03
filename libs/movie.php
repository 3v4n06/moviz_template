<?php
function getMovies():array
{
    $movies = [
        [
            "title" => "Interstellar",
            "summary" => "test",
            "release_date" => "2014"
        ],
        [
            "title" => "Avengers",
            "summary" => "test",
            "release_date" => "2012"
        ],
        [
            "title" => "Intouchables",
            "summary" => "test",
            "release_date" => "2011"
        ],
    ];
    return $movies;
}

function getMovieByIndex($index):array
{
    $movies = getMovies();
    return $movies[$index] ?? null;
}
