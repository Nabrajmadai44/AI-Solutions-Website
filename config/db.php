<?php
/**
 * config/db.php
 * PostgreSQL PDO Database Connection
 * AI-Solutions Website
 */

// Database connection constants
define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'ai_solutions');
define('DB_USER', 'postgres');
define('DB_PASS', 'postgres123');

/**
 * getDBConnection()
 * Returns a PDO instance connected to the ai_solutions PostgreSQL database.
 * Throws PDOException on failure. 
 *
 * @return PDO
 */
function getDBConnection(): PDO
{
    static $pdo = null; // Singleton pattern — reuse connection

    if ($pdo === null) {
        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }

    return $pdo;
}
