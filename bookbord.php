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

<div class="container py-4 py-md-5">
    <div class="row align-items-start g-4 g-lg-5">
        <div class="col-12 col-md-6">
            <h1 class="bookbordtitle mb-1">Book et bord</h1>
            <p class="bookbordcopy mb-3" id="bookingCopy">Vi har gjort plads til dig!</p>
            <div class="row" id="bookingImage">
                <div class="col-12 col-md-12">
                    <div class="ratio ratio-16x9 rounded-4 overflow-hidden">
                        <img src="img/cafeKaf/rightSide.jpg" alt="" class="w-100 h-100 object-fit-cover">
                    </div>
                </div>

            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="bg-light-gray bg-opacity-50 rounded-4 p-3 p-md-4" id="bookingCard">
                <div id="guestStep">
                <p class="small mb-2">Trin 1 af 4</p>

                <div class="row g-2 mb-3">
                    <div class="col-3">
                        <div class="border-bottom border-3 border-olive-green rounded-pill mb-1"></div>
                        <small class="small fw-semibold text-olive-green">Gæster</small>
                    </div>
                    <div class="col-3">
                        <div class="border-bottom border-3 border-light-gray rounded-pill mb-1"></div>
                        <small class="small text-secondary">Dato</small>
                    </div>
                    <div class="col-3">
                        <div class="border-bottom border-3 border-light-gray rounded-pill mb-1"></div>
                        <small class="small text-secondary">Tid</small>
                    </div>
                    <div class="col-3">
                        <div class="border-bottom border-3 border-light-gray rounded-pill mb-1"></div>
                        <small class="small text-secondary">Detaljer</small>
                    </div>
                </div>

                <div class="border-top border-light-gray mb-3"></div>

                <h2 class="guesttitle mb-1" id="guesttitle">Hvor mange kommer I?</h2>
                <p class="guestcopy mb-3">Vælg, hvor mange I bliver.</p>

                <div class="mb-3" role="radiogroup" aria-labelledby="guesttitle">
                    <div class="row g-2">
                        <div class="col-6">
                            <input class="btn-check" type="radio" name="guests" id="guests1" value="1">
                            <label class="guestoption rounded-3 w-100 py-2 fw-semibold" for="guests1">1 person</label>
                        </div>
                        <div class="col-6">
                            <input class="btn-check" type="radio" name="guests" id="guests2" value="2" checked>
                            <label class="guestoption rounded-3 w-100 py-2 fw-semibold" for="guests2">2 personer</label>
                        </div>
                        <div class="col-6">
                            <input class="btn-check" type="radio" name="guests" id="guests3" value="3">
                            <label class="guestoption rounded-3 w-100 py-2 fw-semibold" for="guests3">3 personer</label>
                        </div>
                        <div class="col-6">
                            <input class="btn-check" type="radio" name="guests" id="guests4" value="4">
                            <label class="guestoption rounded-3 w-100 py-2 fw-semibold" for="guests4">4 personer</label>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-olive-green text-white rounded-pill w-100 py-2 fw-semibold" id="showDateStep">Vælg dato</button>
                </div>

                <div id="dateStep" class="d-none">
                    <p class="small mb-2">Trin 2 af 4</p>

                    <div class="row g-2 mb-3">
                        <div class="col-3">
                            <div class="border-bottom border-3 border-olive-green rounded-pill mb-1"></div>
                            <small class="small fw-semibold text-olive-green">Gæster</small>
                        </div>
                        <div class="col-3">
                            <div class="border-bottom border-3 border-olive-green rounded-pill mb-1"></div>
                            <small class="small fw-semibold text-olive-green">Dato</small>
                        </div>
                        <div class="col-3">
                            <div class="border-bottom border-3 border-light-gray rounded-pill mb-1"></div>
                            <small class="small text-secondary">Tid</small>
                        </div>
                        <div class="col-3">
                            <div class="border-bottom border-3 border-light-gray rounded-pill mb-1"></div>
                            <small class="small text-secondary">Detaljer</small>
                        </div>
                    </div>

                    <div class="border-top border-light-gray mb-3"></div>

                    <h2 class="datetitle mb-3">Vælg en dato</h2>
                    <div class="bookingguests rounded-3 px-3 py-2 mb-3" id="dateGuestSummary"></div>

                    <div class="bg-white rounded-3 p-2 mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <button type="button" class="btn btn-link text-dark text-decoration-none p-1" id="previousMonth" aria-label="Forrige måned">‹</button>
                            <h3 class="calendarMonth mb-0" id="calendarMonth"></h3>
                            <button type="button" class="btn btn-link text-dark text-decoration-none p-1" id="nextMonth" aria-label="Næste måned">›</button>
                        </div>
                        <div class="row g-1 mb-1" id="calendarWeekdays"></div>
                        <div id="calendarDays"></div>
                    </div>

                    <div class="d-flex flex-wrap gap-3 small mb-3" aria-label="Forklaring på datoernes status">
                        <span><span class="text-secondary">○</span> Ledig</span>
                        <span><span class="text-olive-green">●</span> Valgt</span>
                        <span><span class="text-secondary">○</span> Ikke ledig</span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <button type="button" class="btn btn-link text-dark text-decoration-none px-0" id="backToGuests">‹ Tilbage</button>
                        <button type="button" class="btn btn-olive-green text-white rounded-pill px-4 py-2 fw-semibold" id="showTimeStep" disabled>Vælg tidspunkt</button>
                    </div>
                </div>

                <div id="timeStep" class="d-none">
                    <p class="small mb-2">Trin 3 af 4</p>

                    <div class="row g-2 mb-3">
                        <div class="col-3">
                            <div class="border-bottom border-3 border-olive-green rounded-pill mb-1"></div>
                            <small class="small fw-semibold text-olive-green">Gæster</small>
                        </div>
                        <div class="col-3">
                            <div class="border-bottom border-3 border-olive-green rounded-pill mb-1"></div>
                            <small class="small fw-semibold text-olive-green">Dato</small>
                        </div>
                        <div class="col-3">
                            <div class="border-bottom border-3 border-olive-green rounded-pill mb-1"></div>
                            <small class="small fw-semibold text-olive-green">Tid</small>
                        </div>
                        <div class="col-3">
                            <div class="border-bottom border-3 border-light-gray rounded-pill mb-1"></div>
                            <small class="small text-secondary">Detaljer</small>
                        </div>
                    </div>

                    <div class="border-top border-light-gray mb-3"></div>

                    <h2 class="datetitle mb-1">Vælg et tidspunkt</h2>
                    <p class="guestcopy mb-3">Vælg blandt de ledige tider.</p>
                    <div class="bookingguests rounded-3 px-3 py-2 mb-3" id="timeSummary"></div>

                    <div class="row row-cols-3 g-2 mb-2" id="timeOptions" role="group" aria-label="Vælg tidspunkt"></div>
                    <button type="button" class="btn btn-link text-dark text-decoration-none p-0 mb-3 d-none" id="showMoreTimes" aria-expanded="false">Vis flere tidspunkter</button>

                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <button type="button" class="btn btn-link text-dark text-decoration-none px-0" id="backToDate">‹ Tilbage</button>
                        <button type="button" class="btn btn-olive-green text-white rounded-pill px-4 py-2 fw-semibold" id="showDetailsStep" disabled>Udfyld detaljer</button>
                    </div>
                </div>

                <div id="detailsStep" class="d-none">
                    <p class="small mb-2">Trin 4 af 4</p>

                    <div class="row g-2 mb-3">
                        <div class="col-3">
                            <div class="border-bottom border-3 border-olive-green rounded-pill mb-1"></div>
                            <small class="small fw-semibold text-olive-green">Gæster</small>
                        </div>
                        <div class="col-3">
                            <div class="border-bottom border-3 border-olive-green rounded-pill mb-1"></div>
                            <small class="small fw-semibold text-olive-green">Dato</small>
                        </div>
                        <div class="col-3">
                            <div class="border-bottom border-3 border-olive-green rounded-pill mb-1"></div>
                            <small class="small fw-semibold text-olive-green">Tid</small>
                        </div>
                        <div class="col-3">
                            <div class="border-bottom border-3 border-olive-green rounded-pill mb-1"></div>
                            <small class="small fw-semibold text-olive-green">Detaljer</small>
                        </div>
                    </div>

                    <div class="border-top border-light-gray mb-3"></div>

                    <h2 class="datetitle mb-1">Dine oplysninger</h2>
                    <p class="guestcopy mb-3">Udfyld dine kontaktoplysninger for at booke.</p>
                    <div class="bookingguests rounded-3 px-3 py-2 mb-3" id="detailsSummary"></div>

                    <form id="bookingDetailsForm">
                        <div class="mb-3">
                            <label class="form-label bookinglabel mb-1" for="bookingName">Fulde navn</label>
                            <input class="form-control bookinginput rounded-3" type="text" id="bookingName" name="name" placeholder="Indtast dit navn" autocomplete="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label bookinglabel mb-1" for="bookingEmail">E-mail</label>
                            <input class="form-control bookinginput rounded-3" type="text" id="bookingEmail" name="email" placeholder="navn@eksempel.dk" autocomplete="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label bookinglabel mb-1" for="bookingPhone">Telefonnummer</label>
                            <input class="form-control bookinginput rounded-3" type="text" id="bookingPhone" name="phone" placeholder="+45" autocomplete="tel" required>
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <button type="button" class="btn btn-link text-dark text-decoration-none px-0" id="backToTime">‹ Tilbage</button>
                            <button type="submit" class="btn btn-olive-green text-white rounded-pill px-4 py-2 fw-semibold">Book bord</button>
                        </div>
                    </form>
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
    (() => {
        const guestStep = document.getElementById("guestStep");
        const dateStep = document.getElementById("dateStep");
        const timeStep = document.getElementById("timeStep");
        const detailsStep = document.getElementById("detailsStep");
        const guestChoices = document.querySelectorAll('input[name="guests"]');
        const guestSummary = document.getElementById("dateGuestSummary");
        const copy = document.getElementById("bookingCopy");
        const image = document.getElementById("bookingImage");
        const monthTitle = document.getElementById("calendarMonth");
        const weekdayRow = document.getElementById("calendarWeekdays");
        const calendarDays = document.getElementById("calendarDays");
        const nextDateButton = document.getElementById("showTimeStep");
        const timeOptions = document.getElementById("timeOptions");
        const timeSummary = document.getElementById("timeSummary");
        const moreTimesButton = document.getElementById("showMoreTimes");
        const detailsButton = document.getElementById("showDetailsStep");
        const detailsSummary = document.getElementById("detailsSummary");
        const contactForm = document.getElementById("bookingDetailsForm");
        const contactInputs = [
            [document.getElementById("bookingName"), "bookingName"],
            [document.getElementById("bookingEmail"), "bookingEmail"],
            [document.getElementById("bookingPhone"), "bookingPhone"]
        ];
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        let selectedGuests = sessionStorage.getItem("bookingGuests") || "2";
        let selectedDate = sessionStorage.getItem("bookingDate") || "";
        let selectedTime = sessionStorage.getItem("bookingTime") || "";
        let showAllTimes = false;

        contactInputs.forEach(([input, key]) => {
            input.value = sessionStorage.getItem(key) || "";
            input.addEventListener("input", () => sessionStorage.setItem(key, input.value));
        });
        const savedDate = selectedDate ? new Date(`${selectedDate}T00:00:00`) : null;
        let calendarMonth = savedDate && savedDate >= today
            ? new Date(savedDate.getFullYear(), savedDate.getMonth(), 1)
            : new Date(today.getFullYear(), today.getMonth(), 1);

        guestChoices.forEach((choice) => {
            choice.checked = choice.value === selectedGuests;
            choice.addEventListener("change", () => {
                selectedGuests = choice.value;
                sessionStorage.setItem("bookingGuests", selectedGuests);
            });
        });

        const guestLabel = (count) => `${count} ${count === "1" ? "person" : "personer"}`;

        function renderCalendar() {
            const monthText = calendarMonth.toLocaleDateString("da-DK", {
                month: "long",
                year: "numeric"
            });
            monthTitle.textContent = monthText.charAt(0).toUpperCase() + monthText.slice(1);
            weekdayRow.replaceChildren();
            ["Man", "Tir", "Ons", "Tor", "Fre", "Lør", "Søn"].forEach((weekday) => {
                const column = document.createElement("div");
                column.className = "col calendarWeekday text-center";
                column.textContent = weekday;
                weekdayRow.appendChild(column);
            });

            calendarDays.replaceChildren();
            const year = calendarMonth.getFullYear();
            const month = calendarMonth.getMonth();
            const firstWeekday = (new Date(year, month, 1).getDay() + 6) % 7;
            const numberOfDays = new Date(year, month + 1, 0).getDate();
            const cells = Math.ceil((firstWeekday + numberOfDays) / 7) * 7;

            for (let start = 0; start < cells; start += 7) {
                const week = document.createElement("div");
                week.className = "row g-1 mb-1";

                for (let offset = 0; offset < 7; offset++) {
                    const dayNumber = start + offset - firstWeekday + 1;
                    const column = document.createElement("div");
                    column.className = "col";

                    if (dayNumber > 0 && dayNumber <= numberOfDays) {
                        const date = new Date(year, month, dayNumber);
                        const dateValue = `${year}-${String(month + 1).padStart(2, "0")}-${String(dayNumber).padStart(2, "0")}`;
                        const isUnavailable = date < today || offset === 6;
                        if (isUnavailable && dateValue === selectedDate) {
                            selectedDate = "";
                            sessionStorage.removeItem("bookingDate");
                        }
                        const isSelected = dateValue === selectedDate && !isUnavailable;
                        const dayButton = document.createElement("button");
                        dayButton.type = "button";
                        dayButton.className = "calendarDay w-100 rounded-3";
                        dayButton.textContent = dayNumber;
                        dayButton.disabled = isUnavailable;
                        dayButton.classList.toggle("calendarUnavailable", isUnavailable);
                        dayButton.classList.toggle("calendarSelected", isSelected);
                        dayButton.setAttribute("aria-label", date.toLocaleDateString("da-DK", {
                            day: "numeric",
                            month: "long",
                            year: "numeric"
                        }));

                        if (!isUnavailable) {
                            dayButton.setAttribute("aria-pressed", isSelected ? "true" : "false");
                            dayButton.addEventListener("click", () => {
                                if (selectedDate !== dateValue) {
                                    selectedTime = "";
                                    sessionStorage.removeItem("bookingTime");
                                }
                                selectedDate = dateValue;
                                sessionStorage.setItem("bookingDate", selectedDate);
                                nextDateButton.disabled = false;
                                renderCalendar();
                            });
                        }

                        column.appendChild(dayButton);
                    }

                    week.appendChild(column);
                }

                calendarDays.appendChild(week);
            }

            const currentMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            document.getElementById("previousMonth").disabled = calendarMonth <= currentMonth;
            nextDateButton.disabled = !selectedDate;
        }

        function renderTimeOptions() {
            timeOptions.replaceChildren();
            const chosenDate = new Date(`${selectedDate}T00:00:00`);
            const weekday = chosenDate.getDay();
            if (weekday === 0) {
                const closedMessage = document.createElement("p");
                closedMessage.className = "guestcopy col-12 mb-3";
                closedMessage.textContent = "Vi holder lukket om søndagen.";
                timeOptions.appendChild(closedMessage);
                moreTimesButton.classList.add("d-none");
                detailsButton.disabled = true;
                return;
            }
            const openHour = weekday === 6 ? 9 : 10;
            const closeHour = weekday === 6 ? 14 : 17;
            const now = new Date();
            const times = [];

            for (let minutes = openHour * 60 + 30; minutes < closeHour * 60; minutes += 30) {
                const hour = Math.floor(minutes / 60);
                const minute = minutes % 60;
                const slot = new Date(chosenDate.getFullYear(), chosenDate.getMonth(), chosenDate.getDate(), hour, minute);
                if (slot > now) {
                    times.push(`${String(hour).padStart(2, "0")}.${String(minute).padStart(2, "0")}`);
                }
            }

            times.forEach((time, index) => {
                const column = document.createElement("div");
                column.className = "col";
                if (index >= 9 && !showAllTimes) column.classList.add("d-none");

                const button = document.createElement("button");
                button.type = "button";
                button.className = `timeoption w-100 rounded-3${time === selectedTime ? " timeSelected" : ""}`;
                button.textContent = time;
                button.setAttribute("aria-pressed", time === selectedTime ? "true" : "false");
                button.addEventListener("click", () => {
                    selectedTime = time;
                    sessionStorage.setItem("bookingTime", selectedTime);
                    detailsButton.disabled = false;
                    renderTimeOptions();
                });
                column.appendChild(button);
                timeOptions.appendChild(column);
            });

            moreTimesButton.classList.toggle("d-none", times.length <= 9);
            moreTimesButton.textContent = showAllTimes ? "Vis færre tidspunkter" : "Vis flere tidspunkter";
            moreTimesButton.setAttribute("aria-expanded", showAllTimes ? "true" : "false");
            detailsButton.disabled = !selectedTime;
        }

        document.getElementById("showDateStep").addEventListener("click", () => {
            const chosen = document.querySelector('input[name="guests"]:checked');
            if (!chosen) return;
            selectedGuests = chosen.value;
            sessionStorage.setItem("bookingGuests", selectedGuests);
            guestSummary.textContent = guestLabel(selectedGuests);
            guestStep.classList.add("d-none");
            dateStep.classList.remove("d-none");
            copy.classList.add("d-none", "d-md-block");
            image.classList.add("d-none", "d-md-flex");
            renderCalendar();
        });

        document.getElementById("backToGuests").addEventListener("click", () => {
            dateStep.classList.add("d-none");
            guestStep.classList.remove("d-none");
            copy.classList.remove("d-none", "d-md-block");
            image.classList.remove("d-none", "d-md-flex");
        });

        nextDateButton.addEventListener("click", () => {
            if (!selectedDate) return;
            const date = new Date(`${selectedDate}T00:00:00`);
            const dateText = date.toLocaleDateString("da-DK", {
                weekday: "short",
                day: "numeric",
                month: "long",
                year: "numeric"
            });
            timeSummary.textContent = `${guestLabel(selectedGuests)} · ${dateText.charAt(0).toUpperCase()}${dateText.slice(1)}`;
            dateStep.classList.add("d-none");
            timeStep.classList.remove("d-none");
            renderTimeOptions();
        });

        document.getElementById("backToDate").addEventListener("click", () => {
            timeStep.classList.add("d-none");
            dateStep.classList.remove("d-none");
        });

        detailsButton.addEventListener("click", () => {
            if (!selectedTime || !selectedDate) return;
            const date = new Date(`${selectedDate}T00:00:00`);
            const dateText = date.toLocaleDateString("da-DK", {
                weekday: "short",
                day: "numeric",
                month: "long",
                year: "numeric"
            });
            const formattedDate = `${dateText.charAt(0).toUpperCase()}${dateText.slice(1)}`;
            detailsSummary.textContent = `${guestLabel(selectedGuests)} · ${formattedDate}\nKl. ${selectedTime}`;
            timeStep.classList.add("d-none");
            detailsStep.classList.remove("d-none");
        });

        document.getElementById("backToTime").addEventListener("click", () => {
            detailsStep.classList.add("d-none");
            timeStep.classList.remove("d-none");
        });

        contactForm.addEventListener("submit", (event) => {
            event.preventDefault();
            window.location.href = "404.php";
        });

        moreTimesButton.addEventListener("click", () => {
            showAllTimes = !showAllTimes;
            renderTimeOptions();
        });

        document.getElementById("previousMonth").addEventListener("click", () => {
            calendarMonth = new Date(calendarMonth.getFullYear(), calendarMonth.getMonth() - 1, 1);
            renderCalendar();
        });

        document.getElementById("nextMonth").addEventListener("click", () => {
            calendarMonth = new Date(calendarMonth.getFullYear(), calendarMonth.getMonth() + 1, 1);
            renderCalendar();
        });

        renderCalendar();
    })();
</script>

</body>
</html>

