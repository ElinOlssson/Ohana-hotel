<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/import.css">
    <script src="/booking.js" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&display=swap" rel="stylesheet">
</head>

<body>
    <header class="hero">
        <section class="hero-hotelname-section">
            <img class="leef" src="/images/logo/leef.png" alt="hotel logo">
            <img  class="text" src="/images/logo/ohana-logo-text.png" alt="hotel text">
        </section>
        <div class="hero-video-container">
            <video class="hero-video" autoplay muted loop playsinline>
                <source src="<?= htmlspecialchars($heroVideo) ?>" type="video/mp4">
            </video>
            <div class="hero-child">
                <nav>
                    <a href="/index.php">Home</a>
                    <a>About</a>
                    <a>Features</a>
                    <a href="/php/bookingpage.php">Book your stay</a>
                    <a>Contact</a>
                </nav>
            </div>