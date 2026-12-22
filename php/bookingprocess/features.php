<?php $features = getFeatures($database);

$selectedCategory = $_GET['category'] ?? 'all';
$selectedTier = $_GET['tier'] ?? 'all';

var_dump($_GET);
var_dump($selectedCategory);
var_dump($features);
?>

<h4>Choose features</h4>

<section class="container-summary-features" id="features">
    <?php require __DIR__ . '/summary.php' ?>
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
    <?php foreach ($features as $feature): ?>
        <?php if ($selectedCategory === 'all' || $feature['activity'] === $selectedCategory) : ?>
            <?php if ($selectedTier === 'all' || $feature['tier'] === $selectedTier) : ?>
                <form action="bookingpage.php" method="post">
                    <article class="feature">
                        <h1><?= $feature['feature'] ?></h1>
                        <p><?= $feature['price'] ?></p>
                    </article>
                </form>
            <?php endif ?>
        <?php endif ?>
    <?php endforeach ?>
</section>