<?php

require __DIR__ . '/functions.php';

$validDates = false;

if (isset($_GET['arrival'], $_GET['departure'])) {
    $arrival = ($_GET['arrival']);
    $departure = ($_GET['departure']);
    $validDates = validateCalenderDates($arrival, $departure);
}

$selectedRoom = 'all';

if (isset($_GET['room-select'])) {
    $selectedRoom = $_GET['room-select'];
}

var_dump($selectedRoom);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking dates</title>
    <link rel="stylesheet" href="../css/import.css">
    <script src="/booking.js" defer></script>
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
                    <form action="/php/bookingpage.php" method="GET">
                        <input class="arrival" type="date" value=<?= $validDates ? htmlspecialchars($arrival) : '' ?> name="arrival" min="2027-01-01" max="2027-01-30" required>
                        <input class="departure" type="date" value=<?= $validDates ? htmlspecialchars($departure) : '' ?> name="departure" min="2027-01-02" max="2027-01-31" required>
                        <button type="submit">Check availability</button>
                        <select name="room-select">
                            <option value="all">All rooms</option>
                            <option value="1">Budget</option>
                            <option value="2">Standard</option>
                            <option value="3">Luxury</option>
                        </select>
                    </form>
                    <div class="calendar-month">Jan 2027</div>
                    <div class="calendar-weekdays">
                        <h3>Mo</h3>
                        <h3>Tue</h3>
                        <h3>Wed</h3>
                        <h3>Thu</h3>
                        <h3>Fri</h3>
                        <h3>Sa</h3>
                        <h3>Su</h3>
                    </div>
                    <div class="calendar-days">
                        <?php foreach ($dates as $date) : ?>
                            <div class="calendar-day">
                                <?= date('j', strtotime($date)) ?>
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