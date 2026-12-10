<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <title>404 – KAF Huset</title>
    <meta name="robots" content="All">
    <meta name="author" content="KAF Huset">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="css/styles.css" rel="stylesheet" type="text/css">


</head>
<body>

<?php include "includes/navbar.php"; ?>

    <main class="error-page container-fluid" aria-labelledby="error-title">
        <section class="error-page__content">
            <p class="error-page__eyebrow">FEJL 404</p>
            <h1 class="error-page__title" id="error-title">Ups! Denne side er ikke på menuen</h1>
            <p class="error-page__message">Vi kan desværre ikke finde den side, du leder efter. Måske er den gået efter en kop kaffe?</p>
            <a class="error-page__button" href="index.php">Tilbage til forsiden</a>
        </section>
        <img class="error-page__illustration" src="img/illustations/coffeeCupBrown.svg" alt="Illustration af en kop kaffe">
    </main>

<?php include "includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
