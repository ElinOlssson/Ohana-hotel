<?php

declare(strict_types=1);

require_once __DIR__ . '/connection.php';

$database->exec("
    CREATE TABLE IF NOT EXISTS rooms (
        id INTEGER PRIMARY KEY,
        type TEXT UNIQUE NOT NULL,
        price INTEGER NOT NULL,
        image TEXT,
        description TEXT
        );

    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE
        );

    CREATE TABLE IF NOT EXISTS features (
        id INTEGER PRIMARY KEY,
        feature VARCHAR(100) UNIQUE NOT NULL,
        activity VARCHAR(100) NOT NULL,
        tier VARCHAR(100) NOT NULL,
        price INTEGER NOT NULL
        );

    CREATE TABLE IF NOT EXISTS bookings (
        id INTEGER PRIMARY KEY,
        user_id INTEGER,
        room_id INTEGER,
        arrivalDate TEXT,
        departureDate TEXT,
        totalePrice INTEGER,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (room_id) REFERENCES rooms(id)
        );
    
    CREATE TABLE IF NOT EXISTS booking_features (
        booking_id INTEGER,
        feature_id INTEGER,
        PRIMARY KEY (booking_id, feature_id),
        FOREIGN KEY (booking_id) REFERENCES bookings(id),
        FOREIGN KEY (feature_id) REFERENCES features(id)
        );

        INSERT OR IGNORE INTO rooms(type, price, image, description)
    VALUES
        ('budget', 2, '/images/rooms/budget.png', 'Discover the charm of island living in our cozy Budget Room. Warm wooden furnishings, natural materials and traditional Hawaiian details create a welcoming atmosphere. Surrounded by lush tropical greenery, it offers a peaceful and comfortable retreat for your island adventure.'),
        ('standard', 4, '/images/rooms/standard.png', 'Wake up to beautiful ocean views in our inviting Standard Room. Inspired by the Hawaiian coastline, the room combines elegant blue accents with natural materials and tropical details. Enjoy a relaxing moment on your private balcony overlooking the ocean and swaying palm trees.'), 
        ('luxury', 6, '/images/rooms/luxuryroom.png', 'Experience the ultimate island escape in our spacious Luxury Room. Enjoy elegant Hawaiian-inspired interiors, a comfortable lounge area and a large private terrace with breathtaking ocean views. Relax on your sun lounger, surrounded by tropical greenery, and embrace the peaceful spirit of Hawaii.');
        
    INSERT OR IGNORE INTO features(feature, activity, tier, price)
    VALUES 
        ('yahtzee', 'games', 'economy', 2),
        ('ping pong table', 'games', 'basic', 4),
        ('hawaiian welcome', 'hotel-specific', 'economy', 2),
        ('dinner & hula show', 'hotel-specific', 'basic', 4),
        ('guided island tour', 'hotel-specific', 'premium', 7),
        ('private volcano experience', 'hotel-specific', 'superior', 9),
        ('mp3 player', 'media', 'economy', 2),
        ('tv', 'media', 'basic', 4),
        ('pool', 'water', 'economy', 2),
        ('scuba diving', 'water', 'basic', 4);

    INSERT OR IGNORE INTO users(username)
    VALUES 
        ('hannaOracle234'),
        ('ladyBug455');

    INSERT OR IGNORE INTO bookings(user_id, room_id, arrivalDate, departureDate, totalePrice)
    VALUES
        (1, 1, '2027-01-01', '2027-01-03', 4),
        (2, 2, '2027-01-01', '2027-01-03', 8);   

");
