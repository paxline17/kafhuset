<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <title>Selskaber | KAF Huset</title>
    <meta name="robots" content="All">
    <meta name="author" content="KAF Huset">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="css/styles.css" rel="stylesheet" type="text/css">

</head>
<body>

<?php include "includes/navbar.php"; ?>

<main class="parties-page">
    <section class="parties-hero" aria-labelledby="parties-title">
        <div class="parties-hero__inner">
            <div class="parties-copy">
                <p class="parties-copy__eyebrow">Hold din næste sammenkomst hos os</p>
                <h1 class="parties-copy__title" id="parties-title">Selskaber i KAF huset</h1>
                <p class="parties-copy__text">Fødselsdag, barnedåb eller firmaarrangement? I KAF huset får I hyggelige rammer, hjemmebagt kage og kaffe, der gør samværet til en god oplevelse.</p>
            </div>
            <div class="parties-photos" aria-label="Kage og kaffe fra KAF Huset">
                <img src="img/cafeKaf/brunch.jpeg" alt="Brunchbord med kager, cupcakes og småkager">
                <img src="img/cafeKaf/bday.jpeg" alt="Fødselsdagskage fra KAF Huset">
                <img src="img/cafeKaf/cafetable.jpeg" alt="Et hyggeligt dækket cafébord">
            </div>
        </div>
    </section>
    <section class="parties-benefits" aria-labelledby="parties-benefits-title">
        <div class="parties-benefits__inner">
            <h2 class="parties-benefits__title" id="parties-benefits-title">Derfor skal du holde dit selskab hos os:</h2>
            <div class="parties-benefits__list">
                <div class="parties-benefit"><img src="img/illustations/coffeeCupWhite.svg" alt=""><span>Nybrygget kaffe og te</span></div>
                <div class="parties-benefit"><img src="img/illustations/people.svg" alt=""><span>Plads til små og store selskaber</span></div>
                <div class="parties-benefit"><img src="img/illustations/cake.svg" alt=""><span>Hjemmebagt kage og søde sager</span></div>
                <div class="parties-benefit"><img src="img/illustations/heart.svg" alt=""><span>Hyggelig stemning og personlig service</span></div>
            </div>
        </div>
    </section>

    <section class="parties-occasions" aria-labelledby="parties-occasions-title">
        <div class="parties-occasions__inner">
            <div class="parties-occasions__copy">
                <p class="parties-occasions__eyebrow">Forskellige anledninger</p>
                <h2 class="parties-occasions__title" id="parties-occasions-title">Vi skaber rammerne</h2>
                <p class="parties-occasions__intro">Uanset om I skal fejre en særlig dag eller samle kollegerne, tilpasser vi rammerne efter jeres behov. Vi er blandt andet vært ved:</p>
                <ul class="parties-occasions__list">
                    <li>Fødselsdag</li>
                    <li>Barnedåb</li>
                    <li>Mødregrupper</li>
                    <li>Firmaarrangementer</li>
                    <li>Julefrokoster</li>
                    <li>Jubilæer</li>
                </ul>
            </div>
            <div class="parties-occasions__photos" aria-label="Selskaber og serveringer hos KAF Huset">
                <img src="img/cafeKaf/cafetable.jpeg" alt="Kager serveret på cafébord">
                <img src="img/cafeKaf/bday.jpeg" alt="Fødselsdagsbord med kage og serveringer">
            </div>
        </div>
    </section>
    <section class="parties-booking" aria-labelledby="parties-booking-title">
        <div class="parties-booking__inner">
            <form class="parties-booking__form" action="selskaber.php" method="post">
                <h2 class="parties-booking__title" id="parties-booking-title">Book dit selskab</h2>
                <p class="parties-booking__intro">Udfyld formularen nedenfor, så vender vi tilbage hurtigst muligt.</p>
                <div class="parties-booking__fields">
                    <label class="visually-hidden" for="booking-name">Navn</label>
                    <input id="booking-name" name="name" type="text" placeholder="Navn" autocomplete="name" required>
                    <label class="visually-hidden" for="booking-email">E-mail</label>
                    <input id="booking-email" name="email" type="email" placeholder="E-mail" autocomplete="email" required>
                    <label class="visually-hidden" for="booking-date">Dato</label>
                    <input id="booking-date" name="date" type="date" aria-label="Dato" required>
                    <label class="visually-hidden" for="booking-guests">Antal gæster</label>
                    <select id="booking-guests" name="guests" required>
                        <option value="" selected disabled>Antal gæster</option>
                        <option value="1-10">1–10 gæster</option>
                        <option value="11-20">11–20 gæster</option>
                        <option value="21-30">21–30 gæster</option>
                        <option value="31+">31 eller flere gæster</option>
                    </select>
                </div>
                <label class="visually-hidden" for="booking-message">Besked</label>
                <textarea id="booking-message" name="message" placeholder="Besked" required></textarea>
                <button class="parties-booking__submit" type="submit">Send besked</button>
            </form>
            <p class="parties-booking__note">Vi glæder os til at høre fra dig.</p>
        </div>
    </section>
</main>

<?php include "includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
