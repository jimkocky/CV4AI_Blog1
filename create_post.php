<?php
require_once "layout/header.php";
require_once "layout/navigation.php";
?>
<div class="container mt-3">
    <h1>Přidat příspěvek</h1>
    <form method="POST" action="form_control/post/create.php">
        <div class="mb-3">
            <label for="title" class="form-label">Nadpis</label>
            <input type="text" class="form-control" id="title" name="title" required minlength="5">
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Obsah</label>
            <textarea class="form-control" id="content" name="content" rows="8" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Uložit</button>
        <a href="/index.php" class="btn btn-secondary">Zpět</a>
    </form>
</div>
<?php require_once "layout/footer.php"; ?>
