<?php
$features = getFeatures($database);
$chosenFeatures = $_SESSION['booking']['features'] ?? [];
$selectedFeatures = getChosenFeatures($features, $chosenFeatures);
$featuresPriceTotal = calculateFeaturePrice($selectedFeatures);
$_SESSION['booking']['totaleFeaturePrice'] = $featuresPriceTotal;

$_SESSION['booking']['totalePrice'] = $_SESSION['booking']['totaleRoomPrice'] + $_SESSION['booking']['totaleFeaturePrice'];
$booking = $_SESSION['booking'] ?? [];
?>

<p>Check in: <?= $booking['arrival'] ?></p>
<p>Check out: <?= $booking['departure'] ?></p>
<p>Nights: <?= $booking['nights'] ?></p>
<p>Room price: <?= $booking['totaleRoomPrice'] ?> coins</p>
<?php if (empty($selectedFeatures)): ?>
    <p>No additional features selected</p>
<?php else : ?>
    <?php foreach ($selectedFeatures as $feature) : ?>
        <div class="feature-content">
            <h1><?= htmlspecialchars($feature['feature']) ?></h1>
            <p><?= $feature['price'] . ' Coins' ?></p>
        </div>
    <?php endforeach ?>
<?php endif ?>

<p>Price for extras: <?= $booking['totaleFeaturePrice'] ?></p>
<p>Total: <?= $booking['totalePrice'] ?></p>
