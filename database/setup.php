<?php
declare(strict_types=1);

require_once __DIR__ . '/connection.php';

$database->exec("
    CREATE TABLE IF NOT EXISTS rooms (
        id INTEGER PRIMARY KEY,
        type VARCHAR(100) UNIQUE NOT NULL,
        price INTEGER NOT NULL
        );

    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE
        );

    CREATE TABLE IF NOT EXISTS features (
        id INTEGER PRIMARY KEY,
        name VARCHAR(100) UNIQUE NOT NULL,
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
");
