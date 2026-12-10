<?php
try {
    // XAMPP defaults for local development.
    $conn = new mysqli("localhost", "root", "", "medicare_delivery");
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
