<?php

session_start();

require __DIR__ . '/functions.php';

$validDates = false;
$nights = 0;

if (isset($_GET['arrival'], $_GET['departure'])) {
    $arrival = ($_GET['arrival']);
    $departure = ($_GET['departure']);
    $validDates = validateCalenderDates($arrival, $departure);
}

if ($validDates) {
    if (
        ($_SESSION['booking']['arrival'] ?? null) !== $arrival ||
        ($_SESSION['booking']['departure'] ?? null) !== $departure
    ) {
        unset($_SESSION['booking']);
    }
    $_SESSION['booking']['arrival'] = $arrival;
    $_SESSION['booking']['departure'] = $departure;
    $nights = calculateNights($_SESSION['booking']['arrival'], $_SESSION['booking']['departure']);
    $_SESSION['booking']['nights'] = $nights;
}

if (isset($_POST['room_id'], $_SESSION['booking']['arrival'], $_SESSION['booking']['departure']) && in_array($_POST['room_id'], ['1', '2', '3'], true) && validateCalenderDates($_SESSION['booking']['arrival'], $_SESSION['booking']['departure'])) {
    $availability = getRoomAvailabilityByDate($_POST['room_id'], $bookedRoomsByDate);
    $isRoomAvailable = isRoomAvailableForStay($availability, $_SESSION['booking']['arrival'], $_SESSION['booking']['departure']);
    if ($isRoomAvailable) {
        $_SESSION['booking']['room_id'] = $_POST['room_id'];

        foreach ($rooms as $room) {
            if ($room['id'] == $_SESSION['booking']['room_id']) {
                $totalRoomPrice = $room['price'] * $_SESSION['booking']['nights'];
                $_SESSION['booking']['totaleRoomPrice'] = $totalRoomPrice;
            }
        }
    }
}

echo '<pre>';
var_dump($_SESSION);
echo '</pre>';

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

<?php
require_once __DIR__ . '/header.php'
?>

<video class="hero-video-booking" autoplay muted loop playsinline>
    <source src="/video/bookingvid.mp4" type="video/mp4">
</video>

<h1 class="booking-hero-title">Book your stay</h1>
</div>
</header>

<main>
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
    <section class="booking-layout">
        <div class="calendar">
            <form class="calendar-booking" action="/php/bookingpage.php" method="GET">
                <label class="calendar-field">
                    <span>Check in</span>
                    <input class="arrival" type="date" value="<?= $validDates ? htmlspecialchars($arrival) : '' ?>" name="arrival" min="2027-01-01" max="2027-01-30" required>
                </label>

                <label class="calendar-field">
                    <span>Check out</span>
                    <input class="departure" type="date" value="<?= $validDates ? htmlspecialchars($departure) : '' ?>" name="departure" min="2027-01-02" max="2027-01-31" required>
                </label>
                <select name="room-select">
                    <option value="all">All rooms</option>
                    <option value="1" <?= $selectedRoom === '1' ? 'selected' : "" ?>>Budget</option>
                    <option value="2" <?= $selectedRoom === '2' ? 'selected' : "" ?>>Standard</option>
                    <option value="3" <?= $selectedRoom === '3' ? 'selected' : "" ?>>Luxury</option>
                </select>
                <button type="submit">Check availability</button>
            </form>
            <div class="calendar-month">
                <h2>JAN 2027</h2>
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

        <section class="booking-process">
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
                                <h3><?= htmlspecialchars($room['type']) ?></h3>
                                <p><?= htmlspecialchars($room['description']) ?></p>
                                <p>check-in 15.00 och check-out 11.00</p>
                                <p>Single room · 1 guest</p>
                                <p class="room-price"><?= $room['price'] . ' coins' . ' /per night' ?></p>
                                <?php $roomTotalPrice = $nights * $room['price']; ?>
                                <p class="room-price"><?= $roomTotalPrice . ' coins for ' . $nights ?>
                                <?= $nights === 1 ? 'night' : 'nights' ?>
                                <p class="room-status"><?= $isRoomAvailable ? 'Available' : 'Unavailable' ?></p>
                                <form action="bookingpage.php" method="post">
                                    <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
                                    <button <?= $isRoomAvailable ? '' : 'disabled' ?>>Select room</button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </section>
</main>
</body>

</html>