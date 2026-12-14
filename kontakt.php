<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="img/logo/logoBlack.png">

    <title>KAF Huset</title>

    <meta name="robots" content="All">
    <meta name="author" content="KAF Huset">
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

<div role="main">
    <div class="py-5">
        <div class="container d-flex flex-column flex-lg-row gap-5">

            <div class="w-100">
                <h1 class="display-4 mb-3">Kontakt</h1>
                <p class="small lh-lg">Har du spørgsmål, eller vil du booke bord eller selskab? Skriv til os, ring eller kig forbi. Vi glæder os til at høre fra dig.</p>
                <hr>
                <h2 class="fs-5 fw-bold mt-4 mb-3">Find os</h2>
                <p class="small d-flex gap-2 mb-2">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Jernbanegade 17A, st.,<br>4800 Nykøbing Falster</span>
                </p>
                <p class="small d-flex gap-2 mb-0">
                    <i class="bi bi-telephone-fill"></i>
                    <span>+45 31 78 30 66</span>
                </p>
            </div>

            <div class="w-100 bg-sand rounded-4 p-4">
                <h2 class="contactFormTitle fs-4 fw-bold">Skriv til os</h2>
                <p class="small mb-4">Udfyld formularen, så vender vi tilbage.</p>

                <form id="contactForm" novalidate>
                    <div class="d-flex flex-column flex-md-row gap-3 mb-3">
                        <div class="w-100">
                            <label for="navn" class="form-label small mb-1">Navn</label>
                            <input type="text" class="form-control border-0" id="navn" required>
                            <div class="invalid-feedback">Skriv dit navn.</div>
                        </div>
                        <div class="w-100">
                            <label for="email" class="form-label small mb-1">E-mail</label>
                            <input type="email" class="form-control border-0" id="email" required>
                            <div class="invalid-feedback">Skriv en gyldig e-mail.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="besked" class="form-label small mb-1">Besked</label>
                        <textarea class="form-control border-0" id="besked" rows="5" required></textarea>
                        <div class="invalid-feedback">Skriv en besked.</div>
                    </div>

                    <button type="submit" class="btn btn-olive-green text-white rounded-pill w-100 fw-semibold">Send besked</button>
                </form>

                <div id="formSuccess" class="alert alert-success mt-3 mb-0 d-none" role="status">
                    Tak for din besked! Vi vender tilbage hurtigst muligt.
                </div>
            </div>

        </div>
    </div>



</div>





<?php
include "includes/footer.php";
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
