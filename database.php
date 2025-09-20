<?php
$host = 'localhost';
$dbname = 'project1';
$username = 'root';
$password = '';

$dbcon = new mysqli($host, $username, $password, $dbname);

if ($dbcon->connect_error) {
    die("Connection failed: " . $dbcon->connect_error);
} else {
    // echo "Connected successfully";
} 

