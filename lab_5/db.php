<?php
$host = "localhost";
$dbname = "course_db";
$username = "root";
$password = "";

$pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
$pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo->exec("USE $dbname");