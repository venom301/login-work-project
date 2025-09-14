<?php

$server = "mysql:host=localhost;dbname=form";
$dbname = "root";
$password = "";

try {
    $pdo = new PDO($server, $dbname, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully"; 
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}