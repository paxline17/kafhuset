<?php
$jsonData = file_get_contents("events.json");
$events = json_decode($jsonData, true) ?? [];
$upcomingEvents = is_array($events["upcomingEvents"] ?? null) ? $events["upcomingEvents"] : [];
?>
<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="img/logo/logoBlack.png">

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

<div role="main">
    <div role="region" class="kafhusetHome" aria-label="Populære valg fra KAF">
        <div class="kafhusetHomeHero">
            <img class="kafhusetHomeImage" src="img/cafeKaf/leftSide.jpg" alt="Hyggelig caféindretning med borde og lænestole">
        </div>

        <div class="kafhusetHomeContent">
            <div class="kafhusetHomeMenu container-fluid">
                <div class="kafhusetHomeMenuInner">
                    <h1 class="kafhusetHomeTitle">Populære udvalg</h1>
                    <ul class="kafhusetHomeItems list-unstyled mb-0" aria-label="Populære drikkevarer">
                        <li><span>BAR KAF</span><span>40 kr</span></li>
                        <li><span>LIL STÆRK</span><span>40 kr</span></li>
                        <li><span>BJARNE</span><span>40 kr</span></li>
                        <li><span>KAF LAT</span><span>45 kr</span></li>
                        <li><span>SKI KOLD LAT</span><span>49 kr</span></li>
                        <li><span>VARM KAKAO</span><span>49 kr</span></li>
                    </ul>
                    <a class="kafhusetHomeMore" href="menukort.php">Se mere</a>
                </div>
            </div>

            <div class="kafhusetHomeDrink">
                <img class="kafhusetHomeDrinkImage" src="img/drinks/KafPink.jpg" alt="KAF kaffe i kop med lyserød baggrund">
            </div>
        </div>
    </div>

    <div role="region" class="kafhusetCookie" aria-labelledby="kafhuset-cookie-title">
        <div class="kafhusetCookieInner">
            <img class="kafhusetCookieImage" src="img/cafeKaf/Cookie.jpg" alt="Månedens hjemmebagte cookie">
            <div class="kafhusetCookieCopy">
                <h2 class="kafhusetCookieTitle" id="kafhuset-cookie-title">Månedens cookie</h2>
                <p class="kafhusetCookieDescription">
                    Vi har igen været lidt for glade for småkagedejen og tryllet en ny favorit frem. Den er bagt med kærlighed og en god portion lyst til noget sødt. Kom forbi og smag.<br>
                    Vi lover ikke, at du kan nøjes med én!
                </p>
                <a class="kafhusetCookieMore" href="menukort.php">Se mere</a>
            </div>
        </div>
    </div>

    <div role="region" class="kafhusetEvents" aria-labelledby="kafhuset-events-title">
        <div class="kafhusetEventsInner">
            <div class="kafhusetEventsHeader">
                <h2 class="kafhusetEventsTitle" id="kafhuset-events-title">Kommende events</h2>
                <a class="kafhusetEventsAll" href="events.php">Se alle events <span aria-hidden="true">→</span></a>
            </div>

            <div class="kafhusetEventsList">
                <?php foreach ($upcomingEvents as $event):
                    $imagePath = $event["image"] ?? "";
                    $isPlaceholderImage = pathinfo($imagePath, PATHINFO_EXTENSION) === "svg";
                    $eventDate = !empty($event["date"]) ? date("d. m. Y", strtotime($event["date"])) : "[Dato]";
                    $eventTime = !empty($event["time"]["start"])
                        ? "KL. " . $event["time"]["start"] . " - " . ($event["time"]["end"] ?? "")
                        : "KL. [Tid]";
                    ?>
                    <div class="kafhusetEvent">
                        <?php if (!empty($imagePath)): ?>
                            <img
                                class="kafhusetEventImage <?= $isPlaceholderImage ? 'kafhusetEventImagePlaceholder' : '' ?>"
                                src="<?= htmlspecialchars($imagePath) ?>"
                                alt="<?= $isPlaceholderImage ? '' : htmlspecialchars($event["title"] ?? "Event") ?>"
                            >
                        <?php endif; ?>

                        <h3 class="kafhusetEventTitle"><?= htmlspecialchars($event["title"] ?? "") ?></h3>
                        <p class="kafhusetEventDescription"><?= htmlspecialchars($event["shortDescription"] ?? "") ?></p>
                        <p class="kafhusetEventDate"><?= htmlspecialchars($eventDate . " - " . $eventTime) ?></p>
                    </div>
                <?php endforeach; ?>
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
