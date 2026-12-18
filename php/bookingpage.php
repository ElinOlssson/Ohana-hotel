<?php
require __DIR__ . '/php/functions.php';



if (isset($_GET['arrival'], $_GET['departure'])) {
    $arrival = htmlspecialchars($_GET['arrival']);
    $departure = htmlspecialchars($_GET['departure']);
    if ($arrival < $departure) {
        return true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <header>
        <section class="hero">
            <img class="image-hero" src="#" alt="herobild"></div>
            <div class="hero-child">
                <nav>
                    <a>catergori</a>
                    <a>catergori</a>
                    <a>catergori</a>
                    <a>catergori</a>
                    <a>catergori</a>
                    <a>catergori</a>
                    <a>catergori</a>
                </nav>

                <div class="calendar">


                </div>
            </div>

        </section>
    </header>

    <main>

    </main>
</body>