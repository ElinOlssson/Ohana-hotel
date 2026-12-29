<?php

session_start();

require __DIR__ . '/functions.php';

$validDates = false;
$nights = 0;
$rooms = getRooms($database);
$dates = getDates();
$bookings = getCurrentBookings($database);
$bookedRoomsByDate = getBookedRoomsByDate($bookings, $dates);
$features = getFeatures($database);
$selectedCategory = $_GET['category'] ?? 'all';
$selectedTier = $_GET['tier'] ?? 'all';
$filteredFeatures = filterFeatures($features, $selectedCategory, $selectedTier);
$visibleFeatureIds = array_column($filteredFeatures, 'id');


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

                //går vidare till nästa steg i bokningsprocessen
                $_SESSION['booking']['step'] = 'features';
            }
        }
    }
}

$chosenFeatures = $_SESSION['booking']['features'] ?? [];

if (isset($_POST['add_features']) || isset($_POST['continue_payment'])) {
    $boxes = $_POST['boxes'] ?? [];
    $validId = array_column($features, 'id');
    $validatedFeatures = [];
    foreach ($boxes as $box) {
        if (in_array($box, $validId)) {
            $validatedFeatures[] = $box;
        }
    }

    $remainingFeatures = array_diff($chosenFeatures, $visibleFeatureIds);

    $mergedFeatures = array_merge($remainingFeatures, $validatedFeatures);

    $_SESSION['booking']['features'] = $mergedFeatures;
}

if (isset($_POST['remove_features'])) {
    $_SESSION['booking']['features'] = [];
}

if (isset($_POST['continue_payment'])) {
    $_SESSION['booking']['step'] = 'payment';
}

$chosenFeatures = $_SESSION['booking']['features'] ?? [];
$selectedFeatures = getChosenFeatures($features, $chosenFeatures);
$step = $_SESSION['booking']['step'] ?? 'rooms';

//bokingsprocess-val av icon-beroende-på-steg
$roomIcon = $step === 'rooms' ? 'active.svg' : 'circle-check (1).svg';
$featureIcon = $step === 'features' ? 'active.svg' : 'circle (1).svg';
$paymentIcon = $step === 'payment' ? 'active.svg' : 'circle (1).svg';

if ($step === 'payment') {
    $featureIcon = 'circle-check (1).svg';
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
            <img src="../images/icons/<?= $roomIcon ?>" alt="icon_circle">
        </div>
        <div>
            <h5>Features</h5>
            <img src="../images/icons/<?= $featureIcon ?>" alt="icon_circle">
        </div>
        <div>
            <h5>Payment</h5>
            <img src="../images/icons/<?= $paymentIcon ?>" alt="icon_circle">
        </div>
    </div>

    <?php if ($step === 'rooms') : ?>
        <h4 class="stages-header">Choose room</h4>
        <?php require __DIR__ . '/bookingprocess/rooms.php'  ?>
    <?php elseif ($step === 'features') : ?>
        <h4 class="stages-header">Features</h4>
        <?php require __DIR__ . '/bookingprocess/features.php' ?>
    <?php elseif ($step === 'payment') : ?>
        <h4 class="stages-header">Payment</h4>
        <?php require __DIR__ . '/bookingprocess/payment.php' ?>
    <?php endif ?>

</main>
</body>

</html>