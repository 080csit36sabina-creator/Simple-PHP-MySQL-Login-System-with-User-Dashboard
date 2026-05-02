<?php
$hostname = 'localhost';
$database = 'users';
$username = 'root';
$password = '';

$connection = new mysqli($hostname, $username, $password, $database);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}
?>