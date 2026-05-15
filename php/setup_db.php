<?php
// Direct PDO without dbname first (to create the DB if it doesn't exist)
$host    = 'localhost';
$user    = 'root';
$pass    = '';
$dbname  = 'brewnest_db';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`
                DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");

    // ── Table: contacts ─────────────────────────────────────
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contacts (
            id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name       VARCHAR(120)  NOT NULL,
            email      VARCHAR(180)  NOT NULL,
            subject    VARCHAR(220)  DEFAULT '',
            message    TEXT          NOT NULL,
            ip_address VARCHAR(45)   DEFAULT '',
            created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // ── Table: orders ───────────────────────────────────────
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS orders (
            id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            order_ref    VARCHAR(20)       NOT NULL UNIQUE,
            customer_name  VARCHAR(120)    DEFAULT '',
            customer_email VARCHAR(180)    DEFAULT '',
            items        JSON              NOT NULL,
            total        DECIMAL(10,2)     NOT NULL,
            status       ENUM('pending','confirmed','preparing','ready','delivered','cancelled')
                         DEFAULT 'pending',
            notes        TEXT              DEFAULT '',
            created_at   TIMESTAMP         DEFAULT CURRENT_TIMESTAMP,
            updated_at   TIMESTAMP         DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // ── Table: reviews ──────────────────────────────────────
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS reviews (
            id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name       VARCHAR(120) NOT NULL,
            city       VARCHAR(100) DEFAULT '',
            stars      TINYINT UNSIGNED NOT NULL CHECK (stars BETWEEN 1 AND 5),
            review     TEXT         NOT NULL,
            approved   TINYINT(1)   DEFAULT 0,
            created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // ── Table: newsletter ───────────────────────────────────
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS newsletter (
            id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            email      VARCHAR(180) NOT NULL UNIQUE,
            active     TINYINT(1)   DEFAULT 1,
            created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // ── Seed: approved sample reviews ───────────────────────
    $pdo->exec("
        INSERT IGNORE INTO reviews (name, city, stars, review, approved) VALUES
        ('Sara M.',   'Lahore',      5, 'The Yirgacheffe beans changed my morning completely. Never going back to supermarket coffee.', 1),
        ('Ahmed K.',  'Karachi',     5, 'Ordered the cold brew every day this summer. Perfectly smooth and never bitter.', 1),
        ('Hira J.',   'Islamabad',   5, 'I customized my flat white exactly how I like it — oat milk, extra shot. Flawless.', 1),
        ('Usman R.',  'Rawalpindi',  4, 'The Dark Matter blend is outstanding for my moka pot. Full flavour, great price.', 1),
        ('Nadia T.',  'Lahore',      5, 'Love that they are carbon neutral. The coffee is incredible AND I feel good buying it.', 1),
        ('Bilal A.',  'Faisalabad',  5, 'Fastest shipping I have experienced. Beans arrived within 2 days, super fresh.', 1);
    ");

    header('Content-Type: text/html');
    echo '<h2 style="font-family:sans-serif;color:green">✅ Database setup complete!</h2>';
    echo '<p style="font-family:sans-serif">Database <strong>' . $dbname . '</strong> and all tables created successfully.</p>';
    echo '<p style="font-family:sans-serif"><strong>Tables created:</strong> contacts, orders, reviews, newsletter</p>';
    echo '<p style="font-family:sans-serif">Sample reviews seeded. You can now delete this file.</p>';

} catch (PDOException $e) {
    header('Content-Type: text/html');
    echo '<h2 style="color:red">❌ Setup failed</h2><pre>' . $e->getMessage() . '</pre>';
}
?>