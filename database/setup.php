<?php

declare(strict_types=1);

require_once __DIR__ . '/connection.php';

$database->exec("
    CREATE TABLE IF NOT EXISTS rooms (
        id INTEGER PRIMARY KEY,
        type TEXT UNIQUE NOT NULL,
        price INTEGER NOT NULL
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

    INSERT OR IGNORE INTO rooms(type, price)
    VALUES
        ('budget', 2),
        ('standard', 4), 
        ('luxury', 6);

    INSERT OR IGNORE INTO features(feature, activity, tier, price)
    VALUES 
        ('yahtzee', 'games', 'economy', 2),
        ('ping pong table', 'games', 'basic', 4),
        ('hawaiian welcome', 'hotel-specific', 'economy', 2),
        ('dinner & hula show', 'hotel-specific', 'basic', 4),
        ('guided island tour', 'hotel-specific', 'premium', 7),
        ('private volcano experience', 'hotel-specific', 'superior', 9),
        ('mp3 player', 'economy', 'media', 2),
        ('tv', 'basic', 'media', 4),
        ('pool', 'economy', 'water', 2),
        ('scuba diving', 'basic', 'water', 4);

    INSERT OR IGNORE INTO users(username)
    VALUES 
        ('hannaOracle234'),
        ('ladyBug455');

    INSERT OR IGNORE INTO bookings(user_id, room_id, arrivalDate, departureDate, totalePrice)
    VALUES
        (1, 1, '2027-01-01', '2027-01-03', 4),
        (2, 2, '2027-01-01', '2027-01-03', 8);   
");
 