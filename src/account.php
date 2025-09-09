<?php
    session_start();

    require_once "./components/header.php";
    require_once "./helpers/auth.php";

    if (!isset($_SESSION["user_id"]))
    {
        header("Location: /login.php");
        exit;
    }

    $user = getUser($_SESSION["user_id"]);
?>
<div>
    <h1>Account</h1>
    <p>Login: <strong><?= $user["login"] ?></strong></p>
    <form action="routes/auth.php?action=logout" method="POST">
        <button type="submit">Logout</button>
    </form>
</div>