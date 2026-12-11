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

<?php
$jsonData = file_get_contents("events.json");
$events = json_decode($jsonData, true);
$cookie = $events["monthlyCookie"] ?? [];
$upcomingEvents = is_array($events["upcomingEvents"] ?? null) ? $events["upcomingEvents"] : [];
$pastEvents = is_array($events["pastEvents"] ?? null) ? $events["pastEvents"] : [];
$calendarEvents = [];

foreach (array_merge($upcomingEvents, $pastEvents) as $event) {
    if (!empty($event["date"])) {
        $calendarEvents[] = [
            "date" => $event["date"]
        ];
    }
}
?>

<div class="eventPage flex-grow-1">
    <div class="eventHeader bg-dark-brown text-white py-4 py-md-5">
        <div class="container menuContent">
            <div class="row align-items-center g-4 g-md-5">
                <div class="col-12 col-md-5 order-1">
                    <p class="fw-semibold small mb-3">Månedens cookie</p>

                    <h1 class="eventTitle fs-3 fs-md-2 mb-3">
                        <?= htmlspecialchars($cookie["title"] ?? "") ?>
                    </h1>

                    <p class="mb-md-4">
                        <?= htmlspecialchars($cookie["description"] ?? "") ?>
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
                                src="<?= htmlspecialchars($cookie["image"]) ?>"
                                alt="<?= htmlspecialchars($cookie["title"] ?? "Månedens cookie") ?>"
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
                $modalDate = !empty($event["date"]) ? date("d F", strtotime($event["date"])) : "Dato kommer senere";
                $modalTime = !empty($event["time"]["start"])
                    ? $event["time"]["start"] . " - " . $event["time"]["end"]
                    : "Tidspunkt kommer senere";
                $modalLocation = $event["location"] ?? "";
                $modalPrice = $event["price"]["amount"] ?? "";
                ?>
                <div class="col">
                    <div class="bg-sand rounded-4 p-3 h-100 d-flex flex-column">
                        <?php if (!empty($imagePath)): ?>
                            <div class="ratio ratio-16x9 bg-white rounded-3 overflow-hidden mb-3">
                                <img
                                    class="w-100 h-100 <?= $isPlaceholderImage ? 'object-fit-contain p-3' : 'object-fit-cover' ?>"
                                    src="<?= htmlspecialchars($imagePath) ?>"
                                    alt="<?= htmlspecialchars($event["title"] ?? "Event") ?>"
                                >
                            </div>
                        <?php endif; ?>

                        <h3 class="fs-6 fw-bold mb-2">
                            <?= htmlspecialchars($event["title"] ?? "") ?>
                        </h3>

                        <p class="small mb-3">
                            <?= htmlspecialchars($event["shortDescription"] ?? "") ?>
                        </p>

                        <p class="small fw-bold mt-auto mb-2">
                            <?= htmlspecialchars($eventDate . " - " . $eventTime) ?>
                        </p>

                        <button
                            type="button"
                            class="btn btn-olive-green rounded-pill text-white w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#eventModal"
                            data-event-title="<?= htmlspecialchars($event["title"] ?? "") ?>"
                            data-event-date="<?= htmlspecialchars($modalDate) ?>"
                            data-event-time="<?= htmlspecialchars($modalTime) ?>"
                            data-event-location="<?= htmlspecialchars($modalLocation) ?>"
                            data-event-price="<?= htmlspecialchars((string) $modalPrice) ?>"
                            data-event-image="<?= htmlspecialchars($imagePath) ?>"
                            data-event-short="<?= htmlspecialchars($event["shortDescription"] ?? "") ?>"
                            data-event-description="<?= htmlspecialchars($event["description"] ?? "") ?>"
                        >
                            Se event
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalTitle" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down eventModalDialog">
            <div class="modal-content eventModalContent">
                <div class="eventModalBar bg-caramel">
                    <button type="button" class="btn btn-light rounded-circle" data-bs-dismiss="modal" aria-label="Luk">
                        &times;
                    </button>
                </div>

                <div class="eventModalLayout" id="eventDetailView">
                    <div class="eventModalPhoto">
                        <img id="eventModalImage" src="" alt="">
                    </div>

                    <div class="eventModalDetails">
                        <div class="eventModalCopy">
                            <span class="badge rounded-pill bg-light-gray text-black px-3 py-2 mb-2" id="eventModalDate"></span>
                            <h2 class="eventModalTitle" id="eventModalTitle"></h2>
                            <p id="eventModalShort"></p>

                            <div class="eventModalFacts">
                                <span><i class="bi bi-clock-fill text-black me-2"></i><span id="eventModalTime"></span></span>
                                <span><i class="bi bi-geo-alt text-black me-2"></i><span id="eventModalLocation"></span></span>
                            </div>

                            <p class="eventModalDescription mb-3" id="eventModalDescription"></p>
                        </div>

                        <div class="eventModalBooking bg-caramel text-white">
                            <div class="eventModalBookingTop">
                                <strong id="eventModalPrice"></strong>
                                <div class="eventModalQuantity bg-olive-green">
                                    <button type="button" id="eventQuantityDown" aria-label="Færre billetter">−</button>
                                    <span id="eventQuantity">1</span>
                                    <button type="button" id="eventQuantityUp" aria-label="Flere billetter">+</button>
                                </div>
                            </div>
                            <button type="button" class="btn btn-olive-green rounded-pill text-white w-100" id="eventModalBuy">
                                Køb
                            </button>
                        </div>
                    </div>
                </div>

                <div class="ticketCheckout d-none" id="ticketCheckout">
                    <div class="container-fluid p-3 p-md-4">
                        <button type="button" class="btn btn-link text-dark px-0 mb-2" id="checkoutBack">
                            <i class="bi bi-arrow-left me-2"></i>Tilbage til event
                        </button>

                        <h2 class="h3 mb-4">Dine oplysninger</h2>

                        <div class="row g-4">
                            <div class="col-12 col-md-7">
                                <form id="checkoutForm">
                                    <div class="mb-3">
                                        <label class="form-label" for="buyerName">Navn</label>
                                        <input class="form-control" id="buyerName" name="buyerName" type="text" autocomplete="name">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="buyerEmail">E-mail</label>
                                        <input class="form-control" id="buyerEmail" name="buyerEmail" type="text" autocomplete="email">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="buyerPhone">Telefon</label>
                                        <input class="form-control" id="buyerPhone" name="buyerPhone" type="text" autocomplete="tel">
                                    </div>

                                    <fieldset class="mb-3">
                                        <legend class="fs-6 fw-semibold">Betalingsmåde</legend>

                                        <div class="row g-2 mb-3">
                                            <div class="col-6">
                                                <input class="btn-check" id="paymentCard" name="paymentMethod" type="radio" value="card" checked>
                                                <label class="btn btn-outline-olive-green d-flex w-100 align-items-center justify-content-center gap-2" for="paymentCard">
                                                    <i class="bi bi-credit-card"></i>
                                                    <span>Kort</span>
                                                </label>
                                            </div>

                                            <div class="col-6">
                                                <input class="btn-check" id="paymentMobilePay" name="paymentMethod" type="radio" value="mobilePay">
                                                <label class="btn btn-outline-olive-green d-flex w-100 align-items-center justify-content-center gap-2" for="paymentMobilePay">
                                                    <i class="bi bi-phone"></i>
                                                    <span>MobilePay</span>
                                                </label>
                                            </div>
                                        </div>
                                    </fieldset>

                                    <div id="cardPaymentFields">
                                        <div class="mb-3">
                                            <label class="form-label" for="cardName">Navn på kort</label>
                                            <input class="form-control" id="cardName" name="cardName" type="text" placeholder="Navn som på kortet">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" for="cardNumber">Kortnummer</label>
                                            <input class="form-control" id="cardNumber" name="cardNumber" type="text" placeholder="1234 5678 9012 3456">
                                        </div>

                                        <div class="row g-3 mb-3">
                                            <div class="col-6">
                                                <label class="form-label" for="cardExpiry">Udløbsdato</label>
                                                <input class="form-control" id="cardExpiry" name="cardExpiry" type="text" placeholder="MM/ÅÅ">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label" for="cardCvc">CVC</label>
                                                <input class="form-control" id="cardCvc" name="cardCvc" type="text" placeholder="CVC">
                                            </div>
                                        </div>
                                    </div>

                                    <button class="btn btn-olive-green rounded-pill text-white w-100" type="submit">
                                        Betal
                                    </button>
                                </form>
                            </div>

                            <div class="col-12 col-md-5">
                                <div class="bg-sand rounded-4 p-3 p-md-4 shadow-sm">
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <h3 class="fs-5 fw-bold mb-0">
                                            <span class="d-md-none">Din billet</span>
                                            <span class="d-none d-md-inline">Din kurv</span>
                                        </h3>
                                    </div>
                                    <p class="fw-semibold mb-2" id="checkoutEventName"></p>
                                    <p class="mb-2" id="checkoutQuantity"></p>
                                    <p class="text-secondary mb-3" id="checkoutUnitPrice"></p>
                                    <hr>
                                    <p class="fs-5 fw-bold mb-0" id="checkoutTotal"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="eventPage py-4 py-md-5">
    <div class="container menuContent">
        <div class="row g-4 align-items-start">
            <div class="col-12 col-md-5">
                <div class="calendarCard bg-sand rounded-4 p-3">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <button class="btn btn-sm text-olive-green" id="calendarPrevious" type="button" aria-label="Forrige måned">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <p class="fw-semibold mb-0" id="calendarMonth"></p>
                        <button class="btn btn-sm text-olive-green" id="calendarNext" type="button" aria-label="Næste måned">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>

                    <div class="calendarGrid calendarWeek mb-2">
                        <span>MAN</span>
                        <span>TIR</span>
                        <span>ONS</span>
                        <span>TOR</span>
                        <span>FRE</span>
                        <span>LØR</span>
                        <span>SØN</span>
                    </div>

                    <div class="calendarGrid" id="calendarDays"></div>
                </div>
            </div>

            <div class="col-12 col-md-7">
                <h2 class="eventTitle fs-4 mb-3">Tidligere events</h2>

                <div class="d-grid gap-2">
                    <?php foreach ($pastEvents as $pastEvent):
                        $pastImage = $pastEvent["image"] ?? "";
                        if (!empty($pastImage) && !file_exists($pastImage) && file_exists("img/cafeKaf/" . basename($pastImage))) {
                            $pastImage = "img/cafeKaf/" . basename($pastImage);
                        }
                        $pastDate = !empty($pastEvent["date"]) ? date("d F - Y", strtotime($pastEvent["date"])) : "";
                        $pastTime = !empty($pastEvent["time"]["start"])
                            ? " - KL. " . $pastEvent["time"]["start"] . " - " . $pastEvent["time"]["end"]
                            : "";
                        ?>
                        <div class="pastEventCard bg-sand rounded-4 p-2 d-flex align-items-center gap-2">
                            <?php if (!empty($pastImage)): ?>
                                <img
                                    class="pastEventImage rounded-3"
                                    src="<?= htmlspecialchars($pastImage) ?>"
                                    alt="<?= htmlspecialchars($pastEvent["title"] ?? "Tidligere event") ?>"
                                >
                            <?php endif; ?>

                            <div class="pastEventInfo">
                                <h3 class="fs-6 fw-bold mb-1">
                                    <?= htmlspecialchars($pastEvent["title"] ?? "") ?>
                                </h3>
                                <p class="small mb-1">
                                    <?= htmlspecialchars($pastEvent["shortDescription"] ?? "") ?>
                                </p>
                                <p class="small fw-bold mb-0">
                                    <?= htmlspecialchars($pastDate . $pastTime) ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>


<?php
include "includes/footer.php";
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const eventModal = document.getElementById("eventModal");
    const eventQuantity = document.getElementById("eventQuantity");
    const eventDetailView = document.getElementById("eventDetailView");
    const ticketCheckout = document.getElementById("ticketCheckout");
    const checkoutForm = document.getElementById("checkoutForm");
    const cardPaymentFields = document.getElementById("cardPaymentFields");
    const eventModalBuy = document.getElementById("eventModalBuy");
    let currentEventPrice = 0;

    function updatePaymentFields() {
        const cardSelected = document.getElementById("paymentCard").checked;

        cardPaymentFields.classList.toggle("d-none", !cardSelected);
        cardPaymentFields.querySelectorAll("input").forEach(function (input) {
            input.disabled = !cardSelected;
        });
    }

    function updateCheckoutSummary() {
        const eventTitle = document.getElementById("eventModalTitle").textContent;
        const quantity = Number(eventQuantity.textContent);
        const totalPrice = currentEventPrice * quantity;

        document.getElementById("checkoutEventName").textContent = eventTitle;
        document.getElementById("checkoutQuantity").textContent = "Antal billetter: " + quantity;
        document.getElementById("checkoutUnitPrice").textContent = currentEventPrice.toLocaleString("da-DK") + " kr pr. billet";
        document.getElementById("checkoutTotal").textContent = "I alt: " + totalPrice.toLocaleString("da-DK") + " kr";
    }

    eventModal.addEventListener("show.bs.modal", function (event) {
        const eventButton = event.relatedTarget;
        const eventData = eventButton.dataset;
        const eventImage = document.getElementById("eventModalImage");
        const eventPhoto = eventImage.parentElement;
        const eventShort = document.getElementById("eventModalShort");
        const eventDescription = document.getElementById("eventModalDescription");
        const eventLocation = document.getElementById("eventModalLocation");

        document.getElementById("eventModalTitle").textContent = eventData.eventTitle;
        document.getElementById("eventModalDate").textContent = eventData.eventDate;
        document.getElementById("eventModalTime").textContent = eventData.eventTime;
        document.getElementById("eventModalPrice").textContent = eventData.eventPrice
            ? "Pris: " + eventData.eventPrice + " kr"
            : "Pris kommer senere";

        eventShort.textContent = eventData.eventShort;
        eventShort.hidden = !eventData.eventShort;
        eventDescription.textContent = eventData.eventDescription || "Information om eventet kommer senere.";
        eventLocation.textContent = eventData.eventLocation;
        eventLocation.parentElement.hidden = !eventData.eventLocation;

        eventImage.src = eventData.eventImage || "";
        eventImage.alt = eventData.eventTitle;
        eventPhoto.hidden = !eventData.eventImage;
        eventQuantity.textContent = "1";
        currentEventPrice = Number(eventData.eventPrice) || 0;
        eventModalBuy.disabled = currentEventPrice <= 0;
        eventModalBuy.textContent = currentEventPrice > 0 ? "Køb" : "Billetter kommer senere";
        eventDetailView.classList.remove("d-none");
        ticketCheckout.classList.add("d-none");
        checkoutForm.reset();
        updatePaymentFields();
    });

    eventModalBuy.addEventListener("click", function () {
        updateCheckoutSummary();
        eventDetailView.classList.add("d-none");
        ticketCheckout.classList.remove("d-none");
    });

    document.getElementById("checkoutBack").addEventListener("click", function () {
        ticketCheckout.classList.add("d-none");
        eventDetailView.classList.remove("d-none");
    });

    document.getElementById("paymentCard").addEventListener("change", updatePaymentFields);
    document.getElementById("paymentMobilePay").addEventListener("change", updatePaymentFields);

    checkoutForm.addEventListener("submit", function (event) {
        event.preventDefault();
        window.location.href = "404.php";
    });

    document.getElementById("eventQuantityDown").addEventListener("click", function () {
        eventQuantity.textContent = Math.max(1, Number(eventQuantity.textContent) - 1);
    });

    document.getElementById("eventQuantityUp").addEventListener("click", function () {
        eventQuantity.textContent = Number(eventQuantity.textContent) + 1;
    });
    const calendarEvents = <?= json_encode($calendarEvents, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const calendarMonth = document.getElementById("calendarMonth");
    const calendarDays = document.getElementById("calendarDays");
    const shownMonth = new Date();

    shownMonth.setDate(1);

    function renderCalendar() {
        const year = shownMonth.getFullYear();
        const month = shownMonth.getMonth();
        const monthName = new Intl.DateTimeFormat("da-DK", {
            month: "long",
            year: "numeric"
        }).format(shownMonth);
        const firstWeekday = (new Date(year, month, 1).getDay() + 6) % 7;
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        calendarMonth.textContent = monthName.charAt(0).toUpperCase() + monthName.slice(1);
        calendarDays.innerHTML = "";

        for (let blankDay = 0; blankDay < firstWeekday; blankDay++) {
            const emptyCell = document.createElement("span");
            emptyCell.setAttribute("aria-hidden", "true");
            calendarDays.appendChild(emptyCell);
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const dateKey = year + "-" + String(month + 1).padStart(2, "0") + "-" + String(day).padStart(2, "0");
            const eventsOnDate = calendarEvents.filter(function (event) {
                return event.date === dateKey;
            });
            const dayCell = document.createElement("span");

            dayCell.className = "calendarDay";
            dayCell.textContent = day;

            if (eventsOnDate.length > 0) {
                dayCell.classList.add("calendarHasEvent");
            }

            calendarDays.appendChild(dayCell);
        }
    }

    document.getElementById("calendarPrevious").addEventListener("click", function () {
        shownMonth.setMonth(shownMonth.getMonth() - 1);
        renderCalendar();
    });

    document.getElementById("calendarNext").addEventListener("click", function () {
        shownMonth.setMonth(shownMonth.getMonth() + 1);
        renderCalendar();
    });

    renderCalendar();
</script>
</body>
</html>
