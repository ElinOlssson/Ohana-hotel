<?php

/** @var array $rooms */
/** @var array $dates */
/** @var array $bookedRoomsByDate */
/** @var array $calendarAvailability */
/** @var string $selectedRoom */
/** @var string $arrival */
/** @var string $departure */
/** @var bool $validDates */
/** @var int $nights */

?>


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
                    <h3 class="room-variant_header"><?= htmlspecialchars($room['type']) . " Room" ?></h3>
                    <article class="room">
                        <img src="<?= $room['image'] ?>" alt="<?= $room['type'] ?>">
                        <div class="room-info">
                            <p class="single-room">Single room · 1 guest</p>
                            <p class="description"><?= htmlspecialchars($room['description']) ?></p>
                            <div class="checkIn-container">
                                <div class="checkIn">
                                    <p class="checkin-normal">Check-in</p>
                                    <p class="checkIn-bold">15.00</p>
                                </div>
                                <div class="checkIn">
                                    <p class="checkin-normal">Check-out</p>
                                    <p class="checkIn-bold">11.00</p>
                                </div>
                            </div>
                            <div class="colorbox">
                                <div class="price-section">
                                    <p class="room-price"><?= $room['price'] . ' coins' ?></br>
                                        <span>per night</span>
                                    </p>
                                    <?php $roomTotalPrice = $nights * $room['price']; ?>
                                    <p class="room-price-total"><?= $roomTotalPrice . ' coins ' ?> </br>
                                        <span><?= $nights ?>
                                            <?= $nights === 1 ? 'night' : 'nights' ?></span>
                                    </p>
                                </div>
                                <div class="container-available-button">
                                    <p class="room-status<?= $isRoomAvailable ? 'available' : 'unavailable' ?>"><?= $isRoomAvailable ? 'Available' : 'Unavailable' ?></p>
                                    <form action="bookingpage.php" method="post">
                                        <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
                                        <button <?= $isRoomAvailable ? '' : 'disabled' ?>>Select room</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</section>