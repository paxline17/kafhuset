<?php
/**
 * @var db $db
 */

require "settings/init.php";
?>
<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">

    <title>KAF Huset</title>

    <meta name="robots" content="All">
    <meta name="author" content="KAF Huset">
    <meta name="author" content="Udgiver">
    <meta name="copyright" content="Information om copyright">

    <link href="css/styles.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://kit.fontawesome.com/5458120b39.js" crossorigin="anonymous"></script>


    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="css/styles.css" rel="stylesheet" type="text/css">
</head>

<body>

<?php
include "includes/navbar.php";
?>

<main>
    <section class="kafhuset-home" aria-label="Populære valg fra KAF">
        <div class="kafhuset-home__hero">
            <img class="kafhuset-home__image" src="img/cafeKaf/leftSide.jpg" alt="Hyggelig caféindretning med borde og lænestole">
        </div>

        <div class="kafhuset-home__menu container-fluid">
            <div class="kafhuset-home__menu-inner">
                <h1 class="kafhuset-home__title">Populære udvalg</h1>
                <ul class="kafhuset-home__items list-unstyled mb-0" aria-label="Populære drikkevarer">
                    <li><span>BAR KAF</span><span>40 kr</span></li>
                    <li><span>LIL STÆRK</span><span>40 kr</span></li>
                    <li><span>BJARNE</span><span>40 kr</span></li>
                    <li><span>KAF LAT</span><span>45 kr</span></li>
                    <li><span>SKI KOLD LAT</span><span>49 kr</span></li>
                    <li><span>VARM KAKAO</span><span>49 kr</span></li>
                </ul>
                <a class="kafhuset-home__more" href="menukort.php">Se mere</a>
            </div>
        </div>
    </section>
</main>



<?php
include "includes/footer.php";
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
