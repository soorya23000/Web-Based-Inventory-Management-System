<?php
session_start();

$conn = new mysqli("localhost", "root", "", "inventory_db");

if ($conn->connect_error) {
    die("Database connection failed");
}
?>
