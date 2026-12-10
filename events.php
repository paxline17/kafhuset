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
$upcomingEvents = is_array($events["upcomingEvents"] ?? null) ? $events["upcomingEvents"] : [];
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


<div class="eventPage py-4 py-md-5">
    <div class="container menuContent">
        <div class="mb-3 mb-md-4">
            <p class="fw-semibold small mb-1">Kommende events</p>
            <h2 class="eventTitle fs-2 mb-0">Oplev hyggen i KAF HUSET</h2>
        </div>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($upcomingEvents as $event):
                $imagePath = $event["image"] ?? "";
                $isPlaceholderImage = pathinfo($imagePath, PATHINFO_EXTENSION) === "svg";
                $eventDate = !empty($event["date"]) ? date("d. m. Y", strtotime($event["date"])) : "[Dato]";
                $eventTime = !empty($event["time"]["start"])
                    ? "KL. " . $event["time"]["start"] . " - " . $event["time"]["end"]
                    : "KL. [Tid]";
                ?>
                <div class="col">
                    <div class="bg-sand rounded-4 p-3 h-100 d-flex flex-column">
                        <?php if (!empty($imagePath)): ?>
                            <div class="ratio ratio-16x9 bg-white rounded-3 overflow-hidden mb-3">
                                <img
                                    class="w-100 h-100 <?= $isPlaceholderImage ? 'object-fit-contain p-3' : 'object-fit-cover' ?>"
                                    src="<?= htmlspecialchars($imagePath, ENT_QUOTES, "UTF-8") ?>"
                                    alt="<?= htmlspecialchars($event["title"] ?? "Event", ENT_QUOTES, "UTF-8") ?>"
                                >
                            </div>
                        <?php endif; ?>

                        <h3 class="fs-6 fw-bold mb-2">
                            <?= htmlspecialchars($event["title"] ?? "", ENT_QUOTES, "UTF-8") ?>
                        </h3>

                        <p class="small mb-3">
                            <?= htmlspecialchars($event["shortDescription"] ?? "", ENT_QUOTES, "UTF-8") ?>
                        </p>

                        <p class="small fw-bold mt-auto mb-2">
                            <?= htmlspecialchars($eventDate . " - " . $eventTime, ENT_QUOTES, "UTF-8") ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div>
    <div>
        <div>

        </div>
    </div>
</div>


<?php
include "includes/footer.php";
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
