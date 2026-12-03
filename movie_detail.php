<?php
require_once "libs/pdo.php";
require_once "libs/movie.php";
require_once "templates/header.php";
?>

<div class="container">
    <?php if (isset($_GET["id"]) && $_GET["id"] !== "" 
                && $movie = getMovieById($pdo, $_GET["id"])) {
        
    ?>
        <h1><?=htmlspecialchars($movie["title"]) ?></h1>
        <p><?=htmlspecialchars($movie["summary"]) ?></p>
    <?php } else { ?>
        <h1>Film introuvable</h1>
    <?php } ?>
</div>

<?php require_once "templates/footer.php" ?>