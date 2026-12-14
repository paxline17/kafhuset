<?php
$footerFile = __DIR__ . '/footer.json';
$footerData = json_decode(file_get_contents($footerFile), true);
?>

<footer class="bg-caramel text-white mt-auto py-4 py-lg-5 lh-sm">
    <div class="container">
        <div class="row g-0 align-items-stretch">
            <div class="col-12 col-md-6 col-lg-3 d-flex flex-row flex-md-column align-items-center align-items-md-start text-start pb-3 pb-md-0">
                <a class="d-flex flex-row flex-md-column align-items-center align-items-md-start text-white text-decoration-none" href="index.php" aria-label="Kafhuset, forsiden">
                    <img class="footerLogo img-fluid d-block me-3 me-md-0 mb-md-2" src="img/logo/logoWhite.png" alt="Kafhuset">
                    <span class="d-block small w-75"><?= htmlspecialchars($footerData['tagline']) ?></span>
                </a>
            </div>

            <div role="region" class="col-12 col-md-6 col-lg-3 position-relative pt-3 pb-4 px-md-3 py-lg-0" aria-labelledby="footer-find-us">
                <hr class="d-md-none border-white opacity-50 my-3">
                <span class="vr position-absolute top-0 start-0 h-100 d-none d-lg-block opacity-50" aria-hidden="true"></span>
                <h2 class="h6 fw-bold mb-3" id="footer-find-us">Find os</h2>
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0 small">
                    <li class="d-flex align-items-start gap-3">
                        <i class="bi bi-geo-alt-fill fs-5" aria-hidden="true"></i>
                        <span><?= nl2br(htmlspecialchars($footerData['address'])) ?></span>
                    </li>
                    <li class="d-flex align-items-center gap-3">
                        <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                        <a class="text-white" href="tel:<?= htmlspecialchars($footerData['phone_link']) ?>"><?= htmlspecialchars($footerData['phone']) ?></a>
                    </li>
                </ul>
            </div>

            <div class="col-12 d-none d-md-block d-lg-none">
                <hr class="border-white opacity-50 my-2">
            </div>

            <div role="region" class="col-12 col-md-6 col-lg-3 position-relative pt-3 pb-4 px-md-3 py-lg-0" aria-labelledby="footer-opening-hours">
                <hr class="d-md-none border-white opacity-50 my-3">
                <span class="vr position-absolute top-0 start-0 h-100 d-none d-lg-block opacity-50" aria-hidden="true"></span>
                <h2 class="h6 fw-bold mb-3" id="footer-opening-hours">Åbningstider</h2>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small">
                    <?php foreach ($footerData['opening_hours'] as $hours): ?>
                        <li class="d-flex justify-content-between gap-2">
                            <span class="fw-semibold"><?= htmlspecialchars($hours['day']) ?></span>
                            <span class="text-end text-nowrap"><?= htmlspecialchars($hours['time']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="col-12 d-md-none py-0">
                <hr class="border-white opacity-50 my-3">
            </div>

            <div role="region" class="col-9 col-md-4 col-lg-2 position-relative pt-3 pb-3 px-md-3 py-lg-0" aria-labelledby="footer-follow">
                <span class="vr position-absolute top-0 start-0 h-100 d-none d-lg-block opacity-50" aria-hidden="true"></span>
                <h2 class="h6 fw-bold mb-3" id="footer-follow">Følg med</h2>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small">
                    <?php foreach ($footerData['social'] as $social): ?>
                        <li>
                            <a class="d-flex align-items-center gap-2 text-white text-decoration-none" href="<?= htmlspecialchars($social['url']) ?>" target="_blank" rel="noopener noreferrer">
                                <i class="bi <?= htmlspecialchars($social['icon']) ?> fs-6" aria-hidden="true"></i>
                                <span><?= htmlspecialchars($social['label']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="col-3 col-md-2 col-lg-1 position-relative d-flex justify-content-center align-items-center pt-3 pt-md-0 px-md-2">
                <span class="vr position-absolute top-0 start-0 h-100 d-none d-lg-block opacity-50" aria-hidden="true"></span>
                <img class="footerCoffee img-fluid w-75" src="img/illustations/coffeeCupWhite.svg" alt="En kop kaffe">
            </div>
        </div>
    </div>
</footer>
