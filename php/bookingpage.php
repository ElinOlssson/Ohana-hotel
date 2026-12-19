<?php

require __DIR__ . '/functions.php';

$validDates = false;

if (isset($_GET['arrival'], $_GET['departure'])) {
    $arrival = ($_GET['arrival']);
    $departure = ($_GET['departure']);
    $validDates = validateCalenderDates($arrival, $departure);
}

$selectedRoom = 'all';
$allowedRooms = ['all', '1', '2', '3'];
$calendarAvailability = [];

if (isset($_GET['room-select']) && in_array($_GET['room-select'], $allowedRooms, true)) {
    $selectedRoom = $_GET['room-select'];
}

if ($selectedRoom === 'all') {
    $calendarAvailability = availableRoomCountByDate($rooms, $bookedRoomsByDate);
} elseif ($selectedRoom === '1') {
    $calendarAvailability = getRoomAvailabilityByDate(1, $bookedRoomsByDate);
} elseif ($selectedRoom === '2') {
    $calendarAvailability = getRoomAvailabilityByDate(2, $bookedRoomsByDate);
} elseif ($selectedRoom === '3') {
    $calendarAvailability = getRoomAvailabilityByDate(3, $bookedRoomsByDate);
}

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
                        <input class="arrival" type="date" value="<?= $validDates ? htmlspecialchars($arrival) : '' ?>" name="arrival" min="2027-01-01" max="2027-01-30" required>
                        <input class="departure" type="date" value="<?= $validDates ? htmlspecialchars($departure) : '' ?>" name="departure" min="2027-01-02" max="2027-01-31" required>
                        <select name="room-select">
                            <option value="all">All rooms</option>
                            <option value="1" <?= $selectedRoom === '1' ? 'selected' : "" ?>>Budget</option>
                            <option value="2" <?= $selectedRoom === '2' ? 'selected' : "" ?>>Standard</option>
                            <option value="3" <?= $selectedRoom === '3' ? 'selected' : "" ?>>Luxury</option>
                        </select>
                        <button type="submit">Check availability</button>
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
                            <?php $selectedDays = $validDates && $date >= $arrival && $date < $departure ?>
                            <div class="calendar-day<?= $selectedDays ? ' selectedDays' : '' ?>">
                                <?= date('j', strtotime($date)) ?>
                                <?php if ($selectedRoom === 'all') : ?>
                                    <div class="showAvailableRooms">
                                        <?= $calendarAvailability[$date] . "/" . count($rooms) ?>
                                    </div>
                                <?php else: ?>
                                    <img src="../images/icons/<?= $calendarAvailability[$date] ? 'check.svg' : 'x.svg' ?>"
                                        alt="<?= $calendarAvailability[$date] ? 'Available' : 'Booked' ?>">
                                <?php endif ?>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
        </section>
    </header>

    <main>

        <section class="booking-process">
            <div class="booking-process_stages">
                <div>
                    <h5>Room</h5>
                    <img src="" alt="icon_circle">
                </div>
                <div>
                    <h5>Features</h5>
                    <img src="" alt="icon_circle">
                </div>
                <div>
                    <h5>Payment</h5>
                    <img src="" alt="icon_circle">
                </div>
            </div>
            <?php if ($validDates) : ?>
                <h4>Choose room</h4>
                <div class="booking-process-rooms">
                    <?php foreach ($rooms as $room) : ?>
                        <?php if ($selectedRoom !== 'all' && $selectedRoom != $room['id']) :
                            continue;
                        endif; ?>
                        <?php $isRoomAvailable = false;
                        if ($validDates) :
                            $roomAvailabilityByDate = getRoomAvailabilityByDate($room['id'], $bookedRoomsByDate);
                            $isRoomAvailable = isRoomAvailableForStay($roomAvailabilityByDate, $arrival, $departure);
                        endif ?>
                        <article class="room">
                            <img src="<?= $room['image'] ?>" alt="<?= $room['type'] ?>">
                            <div>
                                <h3><?= $room['type'] ?></h3>
                                <p><?= $room['description'] ?></p>
                                <p class="room-price"><?= $room['price'] . ' coins' ?></p>
                                <p class="room-status"><?= $isRoomAvailable ? 'Available' : 'Unavailable' ?></p>
                                <button <?= $isRoomAvailable ? '' : 'disabled' ?>>Select room</button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>

</html>