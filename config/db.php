<?php
// Údaje k databázi – jsou JEN TADY, nikde jinde v projektu
$host = "192.168.100.88";
$dbname = "tester_blog1";
$db_user = "tester";
$db_password = "tester";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $db_user, $db_password);
    // Při chybě vyhodí výjimku
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Výsledky budou asociativní pole
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Chyba připojení k databázi: " . $e->getMessage());
}
