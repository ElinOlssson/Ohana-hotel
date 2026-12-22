<?php
$booking = $_SESSION['booking'] ?? [];
?>

<p>Check in: <?= $booking['arrival'] ?></p>
<p>Check out: <?= $booking['departure'] ?></p>
<p>Nights: <?= $booking['nights'] ?></p>
<p>Room price: <?= $booking['totaleRoomPrice'] ?> coins</p>
<p>Features: <?= $booking['totalFeaturePrice'] ?? 0 ?> coins</p>