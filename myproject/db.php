<?php

$host = "localhost";
$dbname = "myproject_db";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);

$conn->set_charset("utf8mb4");

?>