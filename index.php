<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">

    <title>KAF Huset</title>

    <meta name="robots" content="All">
    <meta name="author" content="KAF Huset">
    <meta name="copyright" content="Information om copyright">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://kit.fontawesome.com/5458120b39.js" crossorigin="anonymous"></script>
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

        <div class="kafhuset-home__content">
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

            <div class="kafhuset-home__drink">
                <img class="kafhuset-home__drink-image" src="img/drinks/KafPink.jpg" alt="KAF kaffe i kop med lyserød baggrund">
            </div>
        </div>
    </section>

    <section class="kafhuset-cookie" aria-labelledby="kafhuset-cookie-title">
        <div class="kafhuset-cookie__inner">
            <img class="kafhuset-cookie__image" src="img/cafeKaf/Cookie.jpg" alt="Månedens hjemmebagte cookie">
            <div class="kafhuset-cookie__copy">
                <h2 class="kafhuset-cookie__title" id="kafhuset-cookie-title">Månedens cookie</h2>
                <p class="kafhuset-cookie__description">
                    Vi har igen været lidt for glade for småkagedejen og tryllet en ny favorit frem. Den er bagt med kærlighed og en god portion lyst til noget sødt. Kom forbi og smag.<br>
                    Vi lover ikke, at du kan nøjes med én!
                </p>
                <a class="kafhuset-cookie__more" href="menukort.php">Se mere</a>
            </div>
        </div>
    </section>

    <section class="kafhuset-events" aria-labelledby="kafhuset-events-title">
        <div class="kafhuset-events__inner">
            <header class="kafhuset-events__header">
                <h2 class="kafhuset-events__title" id="kafhuset-events-title">Kommende events</h2>
                <a class="kafhuset-events__all" href="events.php">Se alle events <span aria-hidden="true">→</span></a>
            </header>

            <div class="kafhuset-events__list">
                <article class="kafhuset-event">
                    <img class="kafhuset-event__image" src="img/cafeKaf/MurderMystery2.jpg" alt="Stemningsbillede til Murder Mystery 2">
                    <h3 class="kafhuset-event__title">Murder Mystery 2</h3>
                    <p class="kafhuset-event__description">En lokal bogklub mødes for at fejre udgivelsen af deres forfærdelige mysterium. Men da de skåler, falder formanden om. Hendes egen bog viser sig nemlig at være baseret på medlemmernes hemmeligheder.</p>
                    <p class="kafhuset-event__date">28 December - KL 19.00 - 21.00</p>
                </article>

                <article class="kafhuset-event">
                    <img class="kafhuset-event__image kafhuset-event__image--placeholder" src="img/illustations/coffeeCupBrown.svg" alt="">
                    <h3 class="kafhuset-event__title">Event kommer senere</h3>
                    <p class="kafhuset-event__description">Informationen om eventet og datoen kommer senere.</p>
                    <p class="kafhuset-event__date">[Dato] - KL [TID]</p>
                </article>

                <article class="kafhuset-event">
                    <img class="kafhuset-event__image kafhuset-event__image--placeholder" src="img/illustations/coffeeCupBrown.svg" alt="">
                    <h3 class="kafhuset-event__title">Event kommer senere</h3>
                    <p class="kafhuset-event__description">Informationen om eventet og datoen kommer senere.</p>
                    <p class="kafhuset-event__date">[Dato] - KL [TID]</p>
                </article>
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
