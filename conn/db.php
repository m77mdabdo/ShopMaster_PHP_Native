<?php
require_once __DIR__ . "/../config/env.php";

$host = env("DB_HOST", "localhost");
$dbname = env("DB_NAME", "ShopMaster_PHP_Native");
$username = env("DB_USER", "root");
$password = env("DB_PASS", "");

try {

    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

   
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    // echo " Connected to the database successfully!";
} catch (PDOException $e) {
  
    error_log("Database connection failed: " . $e->getMessage());
    http_response_code(500);
    die(json_encode(["status" => false, "error" => "Database connection failed"]));
}


