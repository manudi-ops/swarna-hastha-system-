<?php

// Rename this file to db_connect.php and fill in your own values.
// DO NOT commit db_connect.php to version control.

$localhost = "YOUR_DB_HOST";       // e.g. "localhost" or an IP
$username  = "YOUR_DB_USERNAME";
$password  = "YOUR_DB_PASSWORD";
$dbname    = "store";
$store_url = "http://localhost/swarna-hastha-system/";

// db connection
$connect = new mysqli($localhost, $username, $password, $dbname);

// check connection
if ($connect->connect_error) {
    die("Connection Failed : " . $connect->connect_error);
}
