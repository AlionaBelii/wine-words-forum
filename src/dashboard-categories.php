<?php

session_start();

require_once "./database/connection.php";
require_once "./helpers/auth.php";
require_once "./helpers/statistics.php";
require_once "./helpers/app.php";

if (!isset($_SESSION["user_id"]))
{
    header("Location: /login.php");
    exit;
}

$userId = $_SESSION["user_id"];

$user = getUser($userId);

if ($user["is_admin"] === 0)
{
    header("Location: /index.php");
    exit;
}

$categories = getAll("categories");

?>
<h1>Categories</h1>
<form action="routes/categories.php?action=create" method="POST">
    <input type="text" name="name_ro" placeholder="Name in Romanian" required>
    <input type="text" name="name_ru" placeholder="Name in Russian" required>
    <button type="submit">Add Category</button> 
</form>
<ul>
    <?php foreach ($categories as $category) { ?>
        <li>
            <p>Category id: <strong><?= $category["category_id"] ?></strong></p>
            <p>Name ro: <strong><?= $category["name_ro"] ?></strong></p>
            <p>Name ru: <strong><?= $category["name_ru"] ?></strong></p>
        </li>
    <?php } ?>
</ul>