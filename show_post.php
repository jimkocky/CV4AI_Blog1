<?php
require_once __DIR__ . "/config/db.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Chybí ID příspěvku.");
}
$statement = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$statement->execute([$_GET["id"]]);
$row = $statement->fetch();
if (!$row) {
    die("Příspěvek neexistuje.");
}

require_once "layout/header.php";
require_once "layout/navigation.php";
?>
<div class="container mt-3">
    <div class="card">
        <div class="card-body">
            <h1 class="card-title"><?= $row["title"] ?></h1>
            <p class="card-text"><?= $row["content"] ?></p>
            <a href="/index.php" class="btn btn-secondary">Zpět na příspěvky</a>
        </div>
    </div>
</div>
<?php require_once "layout/footer.php"; ?>
