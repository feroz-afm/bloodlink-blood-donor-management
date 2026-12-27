<?php
require_once __DIR__ . '/config.php';

/**
 * Returns one shared PDO connection.
 * All queries in the project use prepared statements through this object.
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        if (DB_DRIVER === 'sqlite') {
            $fresh = !file_exists(SQLITE_PATH);
            $pdo = new PDO('sqlite:' . SQLITE_PATH, null, null, $options);
            $pdo->exec('PRAGMA foreign_keys = ON');
            if ($fresh) {
                sqlite_install($pdo);
            }
        } else {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        exit('<h2 style="font-family:sans-serif">Database connection failed</h2>'
           . '<p style="font-family:sans-serif">Start MySQL in XAMPP and import <b>database/schema.sql</b> in phpMyAdmin.</p>');
    }
    return $pdo;
}

/** Creates the same three tables in SQLite and loads the demo rows from schema.sql. */
function sqlite_install(PDO $pdo): void
{
    $pdo->exec("
      CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL, email TEXT NOT NULL UNIQUE, password_hash TEXT NOT NULL,
        phone TEXT NOT NULL,
        blood_group TEXT NOT NULL CHECK (blood_group IN ('A+','A-','B+','B-','AB+','AB-','O+','O-')),
        district TEXT NOT NULL, is_donor INTEGER NOT NULL DEFAULT 1,
        last_donation TEXT NULL, created_at TEXT NOT NULL);
      CREATE TABLE blood_requests (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        patient_name TEXT NOT NULL,
        blood_group TEXT NOT NULL CHECK (blood_group IN ('A+','A-','B+','B-','AB+','AB-','O+','O-')),
        bags INTEGER NOT NULL DEFAULT 1, hospital TEXT NOT NULL, district TEXT NOT NULL,
        needed_date TEXT NOT NULL, contact_phone TEXT NOT NULL, note TEXT NULL,
        status TEXT NOT NULL DEFAULT 'Open' CHECK (status IN ('Open','Fulfilled','Closed')),
        created_at TEXT NOT NULL, updated_at TEXT NOT NULL);
      CREATE TABLE responses (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        request_id INTEGER NOT NULL REFERENCES blood_requests(id) ON DELETE CASCADE,
        donor_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        message TEXT NULL, created_at TEXT NOT NULL,
        UNIQUE (request_id, donor_id));
    ");
    $sql = file_get_contents(__DIR__ . '/../database/schema.sql');
    $seed = substr($sql, strpos($sql, '-- Demo data'));
    foreach (preg_split('/;\s*\n/', $seed) as $stmt) {
        $stmt = trim(preg_replace('/^--.*$/m', '', $stmt));
        if (stripos($stmt, 'INSERT') === 0) {
            $pdo->exec($stmt);
        }
    }
}
