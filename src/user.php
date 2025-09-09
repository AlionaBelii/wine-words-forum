<?php
    require_once "database/connection.php";
    require_once "helpers/app.php";
     require_once "components/header.php";

    $id = $_GET["id"];
    $sql = "SELECT * FROM users WHERE user_id={$id};";

    $user = getById($sql);

    if (!$user)
    {
        die("User not found! Error 404.");
    }

    $userPostsSQL = "SELECT * FROM posts WHERE user_id={$user['user_id']};";
    $userCommentsSQL = "SELECT * FROM comments WHERE user_id = {$user['user_id']}";

    $userPosts = getAllBySQL($userPostsSQL);
    $userComments = getAllBySQL($userCommentsSQL);
?>

<div>
    <h1>
        <?= $user['login']?>
    </h1>
</div>
<div>
    <h2>Posts:</h2>
    <ul>
        <?php
            foreach ($userPosts as $post)
            {
                echo "
                <li>
                    <h3>{$post['title']}</h3>
                    <a href='post.php?id={$post['post_id']}'>View post</a>
                </li>
                ";
            }
        ?>
    </ul>
</div>