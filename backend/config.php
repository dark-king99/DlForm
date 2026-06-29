<?php
/**
 * ============================================================
 *  Digital Liberia — Internship Placement Program
 *  Database configuration (MySQL)
 * ------------------------------------------------------------
 *  NOTE FOR THE ASSIGNED DEVELOPER:
 *  The DATABASE ITSELF IS NOT BUILT in this repository — that is
 *  your task (see backend/DATABASE_TASK.md). This file only holds
 *  the connection settings the backend logic expects.
 *
 *  1. Create the MySQL database + `internship_applications` table
 *     exactly as specified in backend/DATABASE_TASK.md.
 *  2. Update the credentials below (preferably via environment
 *     variables in production — never commit real passwords).
 * ============================================================
 */

// Read from environment first, fall back to local development defaults.
define('DB_HOST', getenv('DL_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DL_DB_PORT') ?: '3306');
define('DB_NAME', getenv('DL_DB_NAME') ?: 'digital_liberia_internship');
define('DB_USER', getenv('DL_DB_USER') ?: 'root');
define('DB_PASS', getenv('DL_DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// Where uploaded supporting documents / photos are stored.
define('UPLOAD_DIR', __DIR__ . '/uploads');

/**
 * Returns a configured PDO connection.
 * Throws PDOException if the database/table has not been built yet.
 */
function dl_db(): PDO
{
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    return new PDO($dsn, DB_USER, DB_PASS, $options);
}
