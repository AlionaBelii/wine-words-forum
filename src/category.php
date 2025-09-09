<?php

    require_once "database/connection.php";
    require_once "helpers/app.php";
    require_once "components/header.php";

    $categoryId = $_GET["id"];

    $categorySQL = "SELECT * FROM categories WHERE category_id = {$categoryId}";

    $category = getById($categorySQL);

    if (!$category)
    {
        die("Category not found. Error 404.");
    }

    $postsSQL = "SELECT * FROM posts WHERE category_id = {$category['category_id']}";

    $posts = getAllBySQL($postsSQL);

?>
<div>
    <h1><?= $category['name_ro'] . "/" . $category['name_ru'] ?></h1>
</div>
<div>
    <h2>Posts:</h2>
    <ul>
        <?php
            foreach ($posts as $post)
            {
                echo "<li>
                    <h3>{$post['title']}</h3>
                    <a href='post.php?id={$post['post_id']}'>View post</a>
                </li>";
            }
        ?>
    </ul>
</div>