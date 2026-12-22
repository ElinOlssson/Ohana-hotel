<?php

declare(strict_types=1);

require __DIR__ . '/../database/connection.php';



//Genererar kalenderns datum
function getDates(): array
{
    $dates = [];
    for ($i = 1; $i <= 31; $i++) {
        $dates[] = sprintf('2027-01-%02d', $i);
    }
    return $dates;
}
$dates = getDates();

//Hämtar befintliga bokningar
function getCurrentBookings(PDO $database): array
{
    $statement = $database->query('SELECT * FROM bookings');
    $bookings = $statement->fetchAll(PDO::FETCH_ASSOC);
    return $bookings;
}
$bookings = getCurrentBookings($database);

//Får bokade rums-ID:n per datum
function getBookedRoomsByDate(array $bookings, array $dates): array
{
    $bookedRoomsByDate = [];
    foreach ($dates as $date) {
        $bookedRoomsByDate[$date] = [];
        foreach ($bookings as $booking) {
            $bookingArrival =  $booking["arrivalDate"];
            $bookingDeparture = $booking["departureDate"];
            $bookedRoom = $booking["room_id"];
            if ($bookingArrival <= $date && $bookingDeparture > $date) {
                $bookedRoomsByDate[$date][] = $bookedRoom;
            }
        }
    }
    return $bookedRoomsByDate;
}

$bookedRoomsByDate = getBookedRoomsByDate($bookings, $dates);


//Hämtar rum och priser
function getRooms(PDO $database): array
{
    $statement = $database->query('SELECT * FROM rooms');
    $rooms = $statement->fetchAll(PDO::FETCH_ASSOC);
    return $rooms;
}

$rooms = getRooms($database);


//Räknar hur många rum som är tillgängliga per datum
function availableRoomCountByDate(array $rooms, array $bookedRoomsByDate): array
{
    $availableRoomsByDate = [];
    $totalRooms = count($rooms);
    foreach ($bookedRoomsByDate as $date => $bookedRooms) {
        $countBookedRooms = count($bookedRooms);
        $numberOfFreeRooms = $totalRooms - $countBookedRooms;
        $availableRoomsByDate[$date] = $numberOfFreeRooms;
    }
    return $availableRoomsByDate;
}

$availableRoomCountByDate = availableRoomCountByDate($rooms, $bookedRoomsByDate);

//Kollar valt rums tillgänglighet per datum
function getRoomAvailabilityByDate(int $roomId, array $bookedRoomsByDate): array
{
    $roomAvailableByDate = [];
    foreach ($bookedRoomsByDate as $date => $bookedRooms) {
        $notBooked = !in_array($roomId, $bookedRooms);
        $roomAvailableByDate[$date] = $notBooked;
    }
    return $roomAvailableByDate;
}

//validerar datum formatet och att datumet 
function validateCalenderDates(string $arrival, string $departure): bool
{
    $arrivalDate = date_create_from_format('Y-m-d', $arrival);
    $departureDate = date_create_from_format('Y-m-d', $departure);
    if ($arrivalDate === false || $departureDate === false) {
        return false;
    }
    $formattedArrival = date_format($arrivalDate, 'Y-m-d');
    $formattedDeparture = date_format($departureDate, 'Y-m-d');

    if ($arrival !== $formattedArrival || $departure !== $formattedDeparture) {
        return false;
    }
    if ($arrival >= $departure) {
        return false;
    }
    if ($arrival < '2027-01-01') {
        return false;
    }
    if ($departure > '2027-01-31') {
        return false;
    }
    return true;
}

function isRoomAvailableForStay(array $roomAvailableByDate, string $arrival, string $departure): bool
{
    foreach ($roomAvailableByDate as $date => $isAvailable) {
        if ($date >= $arrival && $date < $departure && $isAvailable === false) {
            return false;
        }
    }
    return true;
}
//räkna antal nätter
function calculateNights(string $arrival, string $departure): int {
    $arrival = new DateTime($arrival);
    $departure = new DateTime($departure);
    $nights = date_diff($arrival, $departure);
    return $nights->days;
}

//Avslut på kalender funktioner


//funktioner features

function getFeatures(PDO $database): array {
    $statement = $database->query('SELECT * FROM features');
    $response = $statement->fetchAll(PDO::FETCH_ASSOC);
    return $response;
    }

//Påbörjar funktioner koppling centralbanken