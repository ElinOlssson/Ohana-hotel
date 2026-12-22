<?php $features = getFeatures($database); ?>

<h4>Choose features</h4>

<section class="container-summary-features">
    <?php require __DIR__ . '/summary.php' ?>
    <?php foreach ($features as $feature): ?>
        <article class="feature">
            <h1><?= $feature['feature'] ?></h1>
            <p><?= $feature['price']?></p>
        </article>
    <?php endforeach ?>
</section>