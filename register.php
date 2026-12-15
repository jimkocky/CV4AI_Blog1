<?php
require_once "layout/header.php";
require_once "layout/navigation.php";
?>
<div class="container mt-3">
    <h1>Registrace</h1>
    <form method="POST" action="form_control/user/create.php">
        <div class="mb-3">
            <label for="username" class="form-label">Uživatelské jméno</label>
            <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Heslo</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="mb-3">
            <label for="password_again" class="form-label">Heslo znovu</label>
            <input type="password" class="form-control" id="password_again" name="password_again" required>
        </div>
        <button type="submit" class="btn btn-primary">Zaregistrovat se</button>
    </form>
</div>
<?php require_once "layout/footer.php"; ?>
