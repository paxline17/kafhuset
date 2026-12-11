<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="img/logo/logoBlack.png">

    <title>Kaf Huset</title>

    <meta name="robots" content="All">
    <meta name="author" content="Udgiver">
    <meta name="copyright" content="Information om copyright">

    <link href="css/styles.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://kit.fontawesome.com/5458120b39.js" crossorigin="anonymous"></script>


    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>

<?php
include "includes/navbar.php";
?>

<?php
$jsonData = file_get_contents("menu.json");
$menu = json_decode($jsonData, true);
$sections = is_array($menu["sections"] ?? null) ? $menu["sections"] : [];
?>

<main class="menuPage flex-grow-1">
    <header class="menuHeader text-center py-2 py-md-3">
        <h1 class="menuTitle fs-2 fs-md-1 mb-0">Menu kort</h1>
    </header>

    <div class="container menuContent px-3 px-md-5 py-4 py-md-5">
        <?php foreach ($sections as $sectionIndex => $section):
            $items = is_array($section["items"] ?? null) ? $section["items"] : [];
            $columnBreak = (int) ceil(count($items) / 2);
            ?>
            <section class="menuSection <?= $sectionIndex > 0 ? 'mt-5' : '' ?>" aria-labelledby="menuSectionTitle<?= (int) $sectionIndex ?>">
                <h2 class="menuSectionTitle" id="menuSectionTitle<?= (int) $sectionIndex ?>">
                    <?= htmlspecialchars($section["name"] ?? "", ENT_QUOTES, "UTF-8") ?>
                </h2>

                <ul class="menuItems list-unstyled m-0 d-md-none">
                    <?php foreach ($items as $item): ?>
                        <li class="menuItem">
                            <div class="menuItemTopline">
                                <h3 class="menuItemName mb-0"><?= htmlspecialchars($item["name"] ?? "", ENT_QUOTES, "UTF-8") ?></h3>
                                <?php if (!empty($item["price"])): ?>
                                    <span class="menuItemPrice"><?= htmlspecialchars($item["price"], ENT_QUOTES, "UTF-8") ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($item["description"])): ?>
                                <p class="menuItemDescription mb-0"><?= htmlspecialchars($item["description"], ENT_QUOTES, "UTF-8") ?></p>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="row menuColumns gx-4 gx-xl-5 d-none d-md-flex">
                    <?php foreach ([array_slice($items, 0, $columnBreak), array_slice($items, $columnBreak)] as $columnItems): ?>
                        <div class="col-md-6">
                            <ul class="menuItems list-unstyled m-0">
                                <?php foreach ($columnItems as $item): ?>
                                    <li class="menuItem">
                                        <div class="menuItemTopline">
                                            <h3 class="menuItemName mb-0"><?= htmlspecialchars($item["name"] ?? "", ENT_QUOTES, "UTF-8") ?></h3>
                                            <?php if (!empty($item["price"])): ?>
                                                <span class="menuItemPrice"><?= htmlspecialchars($item["price"], ENT_QUOTES, "UTF-8") ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if (!empty($item["description"])): ?>
                                            <p class="menuItemDescription mb-0"><?= htmlspecialchars($item["description"], ENT_QUOTES, "UTF-8") ?></p>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
</main>

<?php
include "includes/footer.php";
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
