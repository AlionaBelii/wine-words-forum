<?php

session_start();

require_once "./database/connection.php";
require_once "./helpers/auth.php";
require_once "./helpers/statistics.php";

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

$usersCount = getTableCount("user_id", "users");
$categoriesCount = getTableCount("category_id", "categories");
$postsCount = getTableCount("post_id", "posts");
$commentsCount = getTableCount("comment_id", "comments");
$reactionsCount = getTableCount("reaction_id", "reactions");
?>
<h1>Dashboard</h1>
<ul>
    <li>Users: <strong><?= $usersCount ?></strong> - <a href="/dashboard-users.php">See all users</a></li>
    <li>Categories: <strong><?= $categoriesCount ?> - <a href="/dashboard-categories.php">See all categories</a></strong></li>
    <li>Posts: <strong><?= $postsCount ?></strong></li>
    <li>Comments: <strong><?= $commentsCount ?></strong></li>
    <li>Reactions: <strong><?= $reactionsCount ?></strong></li>
</ul>