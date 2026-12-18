<?php

require __DIR__ . '/functions.php';

$validDates = false;

if (isset($_GET['arrival'], $_GET['departure'])) {
    $arrival = ($_GET['arrival']);
    $departure = ($_GET['departure']);
    $validDates = validateCalenderDates($arrival, $departure);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking dates</title>
    <link rel="stylesheet" href="../css/booking.css">
</head>

<body>
    <header>
        <section class="hero">
            <img class="image-hero" src="#" alt="herobild">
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
                    <div class="calendar-month"></div>
                    <div class="calendar-weekdays"></div>
                    <div class="calendar-days">
                        <?php foreach ($dates as $date) : ?>
                            <div class="calendar-day">
                                <?= $date ?>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
        </section>
    </header>

    <main>

    </main>
</body>