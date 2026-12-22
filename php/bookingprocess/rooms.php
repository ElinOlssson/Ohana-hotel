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
                                <?= $nights === 1 ? 'night' : 'nights' ?></p>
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