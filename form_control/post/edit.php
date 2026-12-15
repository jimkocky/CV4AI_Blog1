<?php
require_once __DIR__ . "/../../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $title = $_POST["title"];
    $content = $_POST["content"];
    $minTitleLength = 5;

    if (empty($title)) {
        echo "Musíš vyplnit nadpis";
        die();
    }
    if (empty($content)) {
        echo "Musíš vyplnit obsah";
        die();
    }
    if (strlen($title) < $minTitleLength) {
        echo "Minimální délka nadpisu je: " . $minTitleLength;
        die();
    }

    $statement = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
    $statement->execute([$title, $content, $id]);

    header("Location: /index.php");
    exit;
}
