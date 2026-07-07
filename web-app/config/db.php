<?php
// config/db.php

$host     = "localhost";
$port     = "5432";
$dbname   = "ECOMMERCE";
$user     = "postgres";
$password = "admin1905"; 

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    die("Database connection failed: " . pg_last_error());
}
?>