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

<?php
$jsonData = file_get_contents("events.json");
$events = json_decode($jsonData, true);
$cookie = $events["monthlyCookie"] ?? [];
?>

<div class="eventPage flex-grow-1">
    <div class="eventHeader bg-dark-brown text-white py-4 py-md-5">
        <div class="container menuContent">
            <div class="row align-items-center g-4 g-md-5">
                <div class="col-12 col-md-5 order-1">
                    <p class="fw-semibold small mb-3">Månedens cookie</p>

                    <h1 class="eventTitle fs-3 fs-md-2 mb-3">
                        <?= htmlspecialchars($cookie["title"] ?? "", ENT_QUOTES, "UTF-8") ?>
                    </h1>

                    <p class="mb-md-4">
                        <?= htmlspecialchars($cookie["description"] ?? "", ENT_QUOTES, "UTF-8") ?>
                    </p>

                    <a class="btn btn-olive-green rounded-pill text-white px-4 py-2 d-none d-md-inline-block" href="menukort.php">
                        Menukort
                    </a>
                </div>

                <?php if (!empty($cookie["image"])): ?>
                    <div class="col-8 offset-2 col-md-5 offset-md-1 order-2">
                        <div class="ratio ratio-4x3 rounded-circle overflow-hidden">
                            <img
                                class="w-100 h-100 object-fit-cover"
                                src="<?= htmlspecialchars($cookie["image"], ENT_QUOTES, "UTF-8") ?>"
                                alt="<?= htmlspecialchars($cookie["title"] ?? "Månedens cookie", ENT_QUOTES, "UTF-8") ?>"
                            >
                        </div>
                    </div>
                <?php endif; ?>

                <div class="col-12 order-3 d-md-none">
                    <a class="btn btn-olive-green rounded-pill text-white px-4 py-2" href="menukort.php">
                        Menukort
                    </a>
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
