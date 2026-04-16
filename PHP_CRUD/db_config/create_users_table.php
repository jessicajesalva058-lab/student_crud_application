
<?php
include 'dbconn.php';

// Create users table for authentication
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($connection, $sql)) {
    echo "Users table created successfully!";
} else {
    echo "Error creating table: " . mysqli_error($connection);
}

mysqli_close($connection);
?>