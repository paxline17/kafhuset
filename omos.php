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
<div class="bg-dark-brown text-white py-5">
    <div class="container d-flex flex-column flex-lg-row align-items-center gap-5">
        <div class="w-100">
            <p class="small mb-3">Om os</p>
            <h1 class="display-3">Et hus med plads til hygge</h1>
            <p class="small mt-3 mb-0">Her er der plads til kaffe, kage og gode samtaler.</p>
        </div>
        <img src="img/cafeKaf/couch.jpg" alt="KAF sofa" class="w-100 rounded-4" style="aspect-ratio:3/2;object-fit:cover;min-width:0">
    </div>
</div>

    <div class="py-5">
        <div class="container d-flex flex-column flex-lg-row align-items-center gap-5 mb-5">
            <div class="w-100">
                <h2 class="display-5 mb-3">Hvordan blev KAF til?</h2>
                    <p class="small lh-lg">KAF startede som en drøm om et sted, hvor man kunne mødes over en kop kaffe og et stykke hjemmebagt kage. Med mange timers arbejde og et hus fuld af potentiale blev drømmen langsomt til virkelighed. Hver en krog er indrettet med omtanke, så alle kan føle sig hjemme.</p>
                    </div>
            <img src="img/cafeKaf/Ladder.jpg" alt="renovering" class="w-100 rounded-4" style="aspect-ratio:16/9;object-fit:cover;min-width:0">
        </div>

        <div class="container d-flex flex-column-reverse flex-lg-row align-items-center gap-5">
        <img src="img/cafeKaf/clara.png" alt="Clara står ved disken i KAF" class="w-100 rounded-4" style="aspect-ratio:4/3;object-fit:cover;min-width:0">
        <div class="w-100">
            <h2 class="display-5 mb-3">Menneskerne bag KAF Huset</h2>
            <p class="small lh-lg">Bag KAF huset står Clara, som bager, brygger og tager imod jer med et smil hver dag.</p>
        </div>
    </div>
    </div>

    <div class="bg-dark-brown text-white py-5">
        <div class="container">
            <h2 class="fs-1 mb-4">Det vi tror på</h2>
            <div class="row g-3" id="beliefs"></div>
    </div>
    </div>
</div>

<?php
include "includes/footer.php";
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const beliefs = [
        { title: 'God kaffe', text: 'Nybrygget og lavet med omtanke, kop efter kop' },
        { title: 'Godt bagværk', text: 'Hjemmebagt kage, der smager af kærlighed' },
        { title: 'Gammeldags hygge', text: 'Tid til at sætte sig ned og nyde øjeblikket' },
        { title: 'Fællesskab', text: 'Et sted hvor alle er velkomne omkring bordet' }
    ];

    document.getElementById('beliefs').innerHTML = beliefs.map((b, i) => `
        <div class="col-12 col-lg-3">
            <div class="card bg-white border-0 rounded-3 h-100 p-3 flex-row gap-3 align-items-start">
                <span class="badge rounded-circle bg-light-gray text-dark flex-shrink-0 d-flex align-items-center justify-content-center" style="width:1.6rem;height:1.6rem">0${i + 1}</span>
                <div>
                    <h3 class="beliefTitle fs-6 fw-semibold mb-1">${b.title}</h3>
                    <p class="small text-body-secondary mb-0">${b.text}</p>
                </div>
            </div>
        </div>`).join('');

</script>



</body>
</html>

