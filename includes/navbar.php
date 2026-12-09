<nav class="navbar navbar-expand-lg navbar-dark bg-caramel px-3" aria-label="Hovednavigation">
    <div class="container-fluid">
        <a class="navbar-brand me-auto" href="index.php" aria-label="KAF – hjem">
            <img src="img/logo/logoWhite.png" alt="KAF" width="48" height="48">
        </a>

        <button class="navbar-toggler border-0 shadow-none d-lg-none" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#kafhusetNavbarMenu"
                aria-controls="kafhusetNavbarMenu" aria-label="Åbn menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-top vh-100 d-lg-none" tabindex="-1"
             id="kafhusetNavbarMenu" aria-label="Menu">
            <div class="offcanvas-header justify-content-end">
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Luk menu"></button>
            </div>
            <div class="offcanvas-body px-4">
                <ul class="navbar-nav text-center">
                    <li class="nav-item"><a class="nav-link text-dark py-3 border-bottom border-light-gray" href="index.php">Hjem</a></li>
                    <li class="nav-item"><a class="nav-link text-dark py-3 border-bottom border-light-gray" href="menukort.php">Menukort</a></li>
                    <li class="nav-item"><a class="nav-link text-dark py-3 border-bottom border-light-gray" href="events.php">Events</a></li>
                    <li class="nav-item"><a class="nav-link text-dark py-3 border-bottom border-light-gray" href="selskaber.php">Selskaber</a></li>
                    <li class="nav-item"><a class="nav-link text-dark py-3 border-bottom border-light-gray" href="om-kaf.php">Om KAF</a></li>
                    <li class="nav-item"><a class="nav-link text-dark py-3 border-bottom border-light-gray" href="kontakt.php">Kontakt</a></li>
                    <li class="nav-item d-grid py-3">
                        <a class="btn btn-olive-green text-white fw-semibold kafhusetNavbarBookingooking" href="book-bord.php">Book Bord</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="d-none d-lg-flex ms-auto align-items-center gap-4">
            <a class="nav-link text-white" href="index.php">Hjem</a>
            <a class="nav-link text-white" href="menukort.php">Menukort</a>
            <a class="nav-link text-white" href="events.php">Events</a>
            <a class="nav-link text-white" href="selskaber.php">Selskaber</a>
            <a class="nav-link text-white" href="om-kaf.php">Om KAF</a>
            <a class="nav-link text-white" href="kontakt.php">Kontakt</a>
            <a class="btn btn-olive-green text-white fw-semibold kafhusetNavbarBookingooking px-4 py-2" href="book-bord.php">Book Bord</a>
        </div>
    </div>
</nav>
