<?php
$footerFile = __DIR__ . '/footer.json';
$footerData = json_decode(file_get_contents($footerFile), true);
?>

<footer class="kafhuset-footer bg-caramel text-white mt-auto py-4 py-lg-5">
    <div class="container">
        <div class="row g-0 align-items-stretch">
            <div class="col-12 col-md-6 col-lg-3 text-center text-lg-start pb-4 pb-lg-0">
                <a class="d-inline-block text-white" href="index.php" aria-label="Kafhuset, forsiden">
                    <span class="kafhuset-footer__wordmark d-block" aria-hidden="true">KAF</span>
                    <span class="d-block small mx-auto mx-lg-0 kafhuset-footer__tagline"><?= htmlspecialchars($footerData['tagline']) ?></span>
                </a>
            </div>

            <section class="col-12 col-md-6 col-lg-3 border-top border-white border-opacity-50 border-lg-start pt-3 pb-4 px-lg-3 py-lg-0" aria-labelledby="footer-find-us">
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
            </section>

            <section class="col-12 col-md-6 col-lg-3 border-top border-white border-opacity-50 border-lg-start pt-3 pb-4 px-lg-3 py-lg-0" aria-labelledby="footer-opening-hours">
                <h2 class="h6 fw-bold mb-3" id="footer-opening-hours">Åbningstider</h2>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small">
                    <?php foreach ($footerData['opening_hours'] as $hours): ?>
                        <li class="d-flex justify-content-between gap-2">
                            <span class="fw-semibold"><?= htmlspecialchars($hours['day']) ?></span>
                            <span class="text-end text-nowrap"><?= htmlspecialchars($hours['time']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="col-9 col-md-6 col-lg-2 border-top border-white border-opacity-50 border-lg-start pt-3 pb-3 px-lg-3 py-lg-0" aria-labelledby="footer-follow">
                <h2 class="h6 fw-bold mb-3" id="footer-follow">Følg med</h2>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small">
                    <?php foreach ($footerData['social'] as $social): ?>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi <?= htmlspecialchars($social['icon']) ?> fs-6" aria-hidden="true"></i>
                            <span><?= htmlspecialchars($social['label']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <div class="col-3 col-md-6 col-lg-1 d-flex justify-content-center align-items-center border-top border-white border-opacity-50 border-lg-start pt-3 pt-md-0">
                <img class="kafhuset-footer__coffee" src="img/illustations/coffeeCupWhite.svg" alt="En kop kaffe">
            </div>
        </div>
    </div>
</footer>
