<?php
$host = 'localhost';
$dbname = 'btl_php'; // Matches SQL dump
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $conn; 
} catch (PDOException $e) {
    die("Kết nối thất bại: " . $e->getMessage());
}
?>