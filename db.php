<?php

$conn = new mysqli(
    'mysql-service',
    'root',
    'root',
    'studentdb'
);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "Database connected successfully!";
?>