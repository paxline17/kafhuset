<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="img/logo/logoBlack.png">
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

    <div role="main" class="errorPage container-fluid" aria-labelledby="error-title">
        <div class="errorPageContent">
            <p class="errorPageEyebrow">FEJL 404</p>
            <h1 class="errorPageTitle" id="error-title">Ups! Denne side er ikke på menuen</h1>
            <p class="errorPageMessage">Vi kan desværre ikke finde den side, du leder efter. Måske er den gået efter en kop kaffe?</p>
            <a class="errorPageButton" href="index.php">Tilbage til forsiden</a>
        </div>
        <img class="errorPageIllustration" src="img/illustations/coffeeCupBrown.svg" alt="Illustration af en kop kaffe">
    </div>

<?php include "includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
