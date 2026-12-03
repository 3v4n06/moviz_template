<?php
require_once 'templates/header.php';
require_once 'libs/movie.php';

if (isset($_GET["id"])) {
    $movie = getMovieByIndex($_GET["id"]);
} else {
    $movie = false;
}
?>

<?php if ($movie) { ?>
    <h1><?= $movie["title"] ?></h1>
    <p><?= $movie["summary"] ?></p>
    <p>Date de sortie : <?= $movie["release_date"] ?></p>
<?php } else { ?>
    <h1>Film introuvable</h1>
<?php } ?>

<a href="index.php">Retour à la liste</a>

<?php require_once 'templates/footer.php'; ?>
