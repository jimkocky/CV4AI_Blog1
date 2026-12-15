<?php
require_once __DIR__ . "/../../config/db.php";

if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
    $statement = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $statement->execute([$_GET["id"]]);
}

header("Location: /index.php");
exit;
