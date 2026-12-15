<?php
require_once __DIR__ . "/../../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $password_again = $_POST["password_again"];

    if (empty($username)) {
        echo "Není zadáno uživatelské jméno";
        die();
    }
    if (empty($password) || empty($password_again)) {
        echo "Není zadáno heslo";
        die();
    }
    if ($password !== $password_again) {
        echo "Hesla se neshodují!";
        die();
    }

    // Existuje už uživatel s tímto jménem?
    $statement = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $statement->execute([$username]);
    if ($statement->fetch()) {
        echo "Jméno už existuje!";
        die();
    }

    // Uložíme nového uživatele – heslo jen jako hash, nikdy jako text
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $statement = $pdo->prepare("INSERT INTO users (username, hash_password) VALUES (?, ?)");
    $statement->execute([$username, $hash]);

    header("Location: /login.php");
    exit;
}
