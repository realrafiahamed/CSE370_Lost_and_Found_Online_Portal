<?php
$host = 'localhost';
$user = 'root';
$password = ''; // or your MySQL password
$dbname = 'lostandfound'; // replace with your actual DB name

$mysqli = new mysqli($host, $user, $password, $dbname);
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
?>
