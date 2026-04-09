<?php
/*
|--------------------------------------------------------------------------
| Database Configuration File (config.php) - Using MySQLi Procedural
|--------------------------------------------------------------------------
| Establishes a connection to the 'complaint_system_db'.
*/

// Connection details
define('DB_HOST', 'localhost');
define('DB_USER', 'root');           
define('DB_PASS', '');               
define('DB_NAME', 'complaint_system_db'); // Must match your database name

// Create database connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    // Log error and display a message
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>