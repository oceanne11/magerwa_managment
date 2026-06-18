<?php
// Turn on all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "magerwa_db";

// Create connection
$conn = mysqli_init();
if (!$conn) {
    die("mysqli_init failed");
}

// Set a 5-second timeout so it doesn't hang forever
mysqli_options($conn, MYSQLI_OPT_CONNECT_TIMEOUT, 5);

if (!@mysqli_real_connect($conn, $host, $user, $pass, $dbname)) {
    die("<div style='color:red; font-family:sans-serif; padding:20px; background:#fff5f5; border:1px solid #ffcccc;'>
            <h3>⚠️ Database Connection Failed!</h3>
            <strong>Error Code:</strong> " . mysqli_connect_errno() . "<br>
            <strong>Error Message:</strong> " . mysqli_connect_error() . "
         </div>");
}
?>