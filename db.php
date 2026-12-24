<?php
function connectDB()
{
    $conn = mysqli_connect("127.0.0.1", "root", "", "campus_db");
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
    return $conn;
}
?>
