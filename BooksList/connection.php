<?php

$conn = new mysqli("localhost", "root", "", "books_list");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>