<?php
require_once __DIR__ . "/../../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["username"])) {
        echo "Vyplň uživatelské jméno!";
        die();
    } else if (empty($_POST["password"])) {
        echo "Vyplň heslo!";
        die();
    }

    $statement = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $statement->execute([$_POST["username"]]);
    $user = $statement->fetch();

    if ($user && password_verify($_POST["password"], $user["hash_password"])) {
        session_start();
        $_SESSION["username"] = $user["username"];
        header("Location: /dashboard.php");
        exit;
    } else {
        echo "Špatné uživatelské jméno nebo heslo.";
    }
}