<?php
require_once __DIR__ . "/config/db.php";

// 1) Načtení příspěvku z databáze – MUSÍ být před HTML
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Chybí ID příspěvku.");
}
$statement = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$statement->execute([$_GET["id"]]);
$row = $statement->fetch();
if (!$row) {
    die("Příspěvek neexistuje.");
}

// 2) Vykreslení stránky
require_once "layout/header.php";
require_once "layout/navigation.php";
?>
<div class="container mt-3">
    <h1>Upravit příspěvek</h1>
    <form method="POST" action="form_control/post/edit.php">
        <input type="hidden" name="id" value="<?= $row["id"] ?>">
        <div class="mb-3">
            <label for="title" class="form-label">Nadpis</label>
            <input type="text" class="form-control" id="title" name="title"
                   value="<?= $row["title"] ?>" required minlength="5">
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Obsah</label>
            <textarea class="form-control" id="content" name="content" rows="8" required><?= $row["content"] ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Uložit změny</button>
        <a href="/index.php" class="btn btn-secondary">Zpět</a>
    </form>
</div>
<?php require_once "layout/footer.php"; ?>
