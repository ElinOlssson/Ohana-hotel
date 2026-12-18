<?php

require __DIR__ . '/functions.php';

$validDates = false;

if (isset($_GET['arrival'], $_GET['departure'])) {
    $arrival = ($_GET['arrival']);
    $departure = ($_GET['departure']);
    $validDates = validateCalenderDates($arrival, $departure);
}

var_dump($validDates);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <header>
        <section class="hero">
            <img class="image-hero" src="#" alt="herobild"></div>
            <div class="hero-child">
                <nav>
                    <a>catergori</a>
                    <a>catergori</a>
                    <a>catergori</a>
                    <a>catergori</a>
                    <a>catergori</a>
                    <a>catergori</a>
                    <a>catergori</a>
                </nav>

                <div class="calendar">
                    <div class="calender-month"></div>
                    <div class="calender-weekdays"></div>
                    <?php foreach($dates as $date) :?>
                    <div class="calendar-days">
                        <?= $date ?>
                    </div>
                    <?php endforeach ?>
                </div>
            </div>

        </section>
    </header>

    <main>

    </main>
</body>