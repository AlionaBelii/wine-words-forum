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

$users = getAll("users");

?>
<h1>Users</h1>
<ul>
    <?php foreach ($users as $user) { ?>
        <li>
            <p>User Id: <strong><?= $user['user_id'] ?></strong></p>
            <p>Login: <strong><?= $user['login'] ?></strong></p>
            <p>Email: <strong><?= $user['email'] ?></strong></p>
            <p>Is admin: <strong><?= $user['is_admin'] ? "Yes" : "No" ?></strong></p>
        </li>
    <?php } ?>
</ul>