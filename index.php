<?php
require_once __DIR__ . "/config/db.php";

$statement = $pdo->query("SELECT * FROM posts");
$prispevky = $statement->fetchAll();

require_once "layout/header.php";
require_once "layout/navigation.php";
?>
    <div class="container mt-3">
        <?php
        if (isset($_SESSION["username"])) {
            echo('<a href="create_post.php" class="btn btn-primary mt-2 mb-2">Přidat příspěvek</a>');
        }
        ?>
        <?php
        foreach ($prispevky as $prispevek) {
            echo('
            <div class="post">
                <div class="card" style="width: 100%">
                    <div class="card-body">
                        <h5 class="card-title">' . $prispevek["title"] . '</h5>
                        <p class="card-text">' . $prispevek["content"] . '</p>
                        <a href="show_post.php?id=' . $prispevek["id"] . '" class="btn btn-outline-primary">Číst</a>
                        <a href="edit_post.php?id=' . $prispevek["id"] . '" class="btn btn-warning">Editovat</a>
                        <a href="form_control/post/delete.php?id=' . $prispevek["id"] . '" class="btn btn-danger">Smazat</a>
                    </div>
                </div>
                <br>
            </div>
            ');
        }
        ?>
    </div>
<?php
require_once "layout/footer.php";
