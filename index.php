<?php
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/import.css">
    <script src="/booking.js" defer></script>
</head>

<body>
    <header class="hero">
        <video class="hero-video" autoplay muted loop playsinline>
            <source src="video/myohanavideo.mp4" type="video/mp4">
        </video>
        <div class="hero-child">
            <nav>
                <a>Home</a>
                <a>catergori</a>
                <a>catergori</a>
                <a>catergori</a>
                <a>catergori</a>
                <a>catergori</a>
                <a>catergori</a>
            </nav>
        </div>
        <form class="calendar-index" action="/php/bookingpage.php" method="GET">
            <label class="calendar-field">
                <span>Check in</span>
                <input class="arrival" type="date" name="arrival" min="2027-01-01" max="2027-01-30" required>
            </label>
            <label class="calendar-field">
                <span>Check out</span>
                <input class="departure" type="date" name="departure" min="2027-01-02" max="2027-01-31" required>
            </label>
            <button type="submit">Check availability</button>
        </form>
    </header>
    <main>
        <section class="feature-section">
            <h1>Extras</h1>
            <div class="feature-water">
                <div class="feature-water_pool">
                    <img src="images/textbild.jpg" alt="pool">
                    <div>
                        <h2>Pool</h2>
                        <article></article>
                    </div>
                </div>

                <div class="feature-water_scubadiving">
                    <img src="images/textbild.jpg" alt="scubadiving">
                    <div>
                        <h2>Scuba diving</h2>
                        <article></article>
                    </div>
                </div>
            </div>
            <div class="feature-media">
                <div class="feature-media-tv">
                    <img src="images/textbild.jpg" alt="tv">
                    <div>
                        <h2>TV</h2>
                        <article></article>
                    </div>
                </div>
                <div class="feature-media_mp3">
                    <img src="images/textbild.jpg" alt="mp3">
                    <div>
                        <h2>Mp3</h2>
                        <article></article>
                    </div>
                </div>
            </div>
        </section>
    </main>

</body>

</html>