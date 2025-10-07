<?php
/**
 * database_connection.php
 * Configuration and connection logic for the MySQL database.
 * This file should be included by controllers or models before any database interaction.
 */

// --- 1. Define Database Configuration Constants ---
// NOTE: You must replace these placeholder values with your actual database details.

define('DB_SERVER', 'localhost:3307'); // Database server address (often 'localhost' for local development)
define('DB_USERNAME', 'root');    // Database username (e.g., 'root' for default XAMPP/WAMP)
define('DB_PASSWORD', '');        // Database password (empty/blank for default XAMPP/WAMP 'root' user)
define('DB_NAME', 'logistics1_db'); // The name of your database

// --- 2. Establish Database Connection ---

// Create a new connection instance
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// --- 3. Check Connection for Errors ---

// Check if the connection was successful
if ($conn->connect_error) {
    // If there is an error, stop the script and display the error message
    die("ERROR: Could not connect to the database. " . $conn->connect_error);
}

// Optional: Set the character set to utf8mb4 for proper handling of all characters
$conn->set_charset("utf8mb4");

// NOTE: The $conn variable is now your active database connection object,
// ready to be used by your Models and Controllers.

?>