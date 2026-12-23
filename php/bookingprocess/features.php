<?php

$features = getFeatures($database);

$selectedCategory = $_GET['category'] ?? 'all';
$selectedTier = $_GET['tier'] ?? 'all';
$chosenFeatures = $_SESSION['booking']['features'] ?? [];
$filteredFeatures = filterFeatures($features, $selectedCategory, $selectedTier);
$visibleFeatureIds = array_column($filteredFeatures, 'id');

if (isset($_POST['add_features'])) {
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

?>

<h4 class="choose-feature">Choose features</h4>

<section class="container-summary-features" id="features">
    <section class="container-selector-and-features">
        <form action="#features" method="get">
            <label for="category">Category</label>
            <select name="category" id="category">
                <option value="all">All categories</option>
                <option value="water" <?= $selectedCategory === 'water' ? 'selected' : '' ?>>Water</option>
                <option value="media" <?= $selectedCategory === 'media' ? 'selected' : '' ?>>Media</option>
                <option value="hotel-specific" <?= $selectedCategory === 'hotel-specific' ? 'selected' : '' ?>>Experiences</option>
                <option value="games" <?= $selectedCategory === 'games' ? 'selected' : '' ?>>Games</option>
            </select>
            <label for="tier">Tier</label>
            <select name="tier" id="tier">
                <option value="all">All tier</option>
                <option value="economy" <?= $selectedTier === 'economy' ? 'selected' : '' ?>>economy</option>
                <option value="basic" <?= $selectedTier === 'basic' ? 'selected' : '' ?>>basic</option>
                <option value="premium" <?= $selectedTier === 'premium' ? 'selected' : '' ?>>Premium</option>
                <option value="superior" <?= $selectedTier === 'superior' ? 'selected' : '' ?>>Superior</option>

            </select>
            <button type="submit">submit</button>
        </form>
        <form action="#features" method="post">
            <div class="feature-cards">
                <?php foreach ($filteredFeatures as $feature): ?>
                    <label class="feature">
                        <input type="checkbox" name="boxes[]" value="<?= $feature['id'] ?>" <?= in_array((string)$feature['id'], $chosenFeatures, true) ? 'checked' : '' ?>>
                        <div class="feature-content">
                            <h1><?= htmlspecialchars($feature['feature']) ?></h1>
                            <p><?= $feature['price'] . ' Coins' ?></p>
                        </div>
                    </label>
                <?php endforeach ?>
            </div>
            <button type="submit" name="add_features">Save selection</button>
            <button type="submit" name="remove_features">remove all features</button>
        </form>
    </section>
    <div class="summary"><?php require __DIR__ . '/summary.php' ?></div>
    <form action="#payment" method="post">
        <button type="submit" name="continue_payment">continue to payment</button>
    </form>
</section>