<?php
    $search = $_GET["search"];

    require_once "./components/header.php";
    require_once "./helpers/app.php";

    $posts = getAllBySQL("SELECT * FROM posts WHERE title LIKE '%{$search}%' OR description LIKE '%{$search}%';");

    $categories = getAllBySQL("SELECT * FROM categories WHERE name_ro LIKE '%{$search}%' OR name_ru LIKE '%{$search}%';");

    $users = getAllBySQL("SELECT * FROM users WHERE login LIKE '%{$search}%';");
?>
<div>
    <h2>Posts:</h2>
    <?php
        if (count($posts) > 0)
        {
            foreach ($posts as $post)
            {
                echo "<a href='/post.php?id={$post['post_id']}'>{$post['title']}</a><br>";
            }
        }
        else
        {
            echo "<p>No posts found.</p>";
        }
    ?>
</div>
<div>
    <h2>Categories:</h2>
    <?php
        if (count($categories) > 0)
        {
            foreach ($categories as $category)
            {
                echo "<a href='/category.php?id={$category['category_id']}'>{$category['name_ro']}/{$category['name_ru']}</a><br>";
            }
        }
        else
        {
            echo "<p>No categories found.</p>";
        }
    ?>
</div>
<div>
    <h2>Users:</h2>
    <?php
        if (count($users) > 0)
        {
            foreach ($users as $user)
            {
                echo "<a href='user.php?id={$user['user_id']}'>{$user['login']}</a><br>";
            }
        }
        else
        {
            echo "<p>No users found.</p>";
        }
    ?>
</div>