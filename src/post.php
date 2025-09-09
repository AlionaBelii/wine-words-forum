<?php

    session_start();

    require_once "./components/header.php";
    require_once "./helpers/app.php";

    $userId = $_SESSION["user_id"] ?? null;

    $isLoggedIn = isset($userId);
    
    $postId = $_GET["id"];

    $sql = "SELECT posts.post_id, posts.title, posts.description, posts.created_at, posts.updated_at, categories.category_id, categories.name_ro, categories.name_ru, users.user_id, users.login FROM posts INNER JOIN categories ON posts.category_id = categories.category_id INNER JOIN users ON posts.user_id = users.user_id WHERE posts.post_id = {$postId};";

    $post = getById($sql);

    if (!$post)
    {
        die("Post not found: 404");
    }

    $commentsSQL = "SELECT * FROM comments INNER JOIN users ON comments.user_id = users.user_id WHERE post_id = {$postId} AND parent_comment_id IS NULL;";

    $comments = getAllBySQL($commentsSQL);
?>
<h1><?= $post["title"] ?></h1>
<p><?= $post["description"] ?></p>
<a href="<?= "category.php?id={$post['category_id']}" ?>"><?= $post['name_ro'] . "/" . $post['name_ru'] ?></a>
<hr>
<a href="<?= "user.php?id={$post['user_id']}" ?>"><?= '@' . $post['login'] ?></a>
<h2>Comments:</h2>
<?php
    if ($isLoggedIn)
    {
        echo "<form action='routes/comments.php?action=create' method='POST'>
            <input type='hidden' name='user_id' value='{$userId}'>
            <input type='hidden' name='post_id' value='{$post['post_id']}'>
            <textarea name='description' rows='3' cols='50' placeholder='Leave your comment here...'></textarea>
            <button type='submit'>Leave comment</button>
        </form>";
    }
    else
    {
        echo "<p><u>Login in order to leave a comment</u></p><a href='login.php'>Login</a>";
    }
?>
<?php
    if (count($comments) > 0)
    {
        foreach ($comments as $comment)
        {
            echo "<div>
                <h3>{$comment['description']}</h3>
                <a href='user.php?id={$comment['user_id']}'>@{$comment['login']}</a>
            </div>";

            echo "<h3>Replies:</h3>";

            if ($isLoggedIn)
            {
                echo "<form action='routes/comments.php?action=reply' method='POST'>
                    <input type='hidden' name='post_id' value='{$post['post_id']}'>
                    <input type='hidden' name='parent_comment_id' value='{$comment['comment_id']}'>
                    <textarea rows='3' cols='50' name='description' placeholder='Leave your reply...' required></textarea>
                    <button type='submit'>Leave your reply...</button>
                </form>";
            }
            else
            {
                echo "<p><u>Login in order to reply</u></p><a href='login.php'>Login</a>";
            }

            $repliesSQL = "SELECT * FROM comments INNER JOIN users ON users.user_id = comments.user_id WHERE parent_comment_id = {$comment['comment_id']};";

            $replies = getAllBySQL($repliesSQL);

            foreach ($replies as $reply)
            {
                echo "<div style='margin-left: 50px; border-left: 1px solid gray; padding-left: 25px;'>
                    <h3>{$reply['description']}</h3>
                    <a href='user.php?id={$reply['user_id']}'>@{$reply['login']}</a>
                </div>";
            }
        }
    }
    else
    {
        echo "<p>No comments yet.</p>";
    }
?>