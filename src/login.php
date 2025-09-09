<?php
    session_start();

    if (isset($_SESSION["user_id"]))
    {
        header("Location: /account.php");
        exit;
    }

    require_once "./components/header.php";
?>
<div>
    <h1>Login</h1>
    <form action="routes/auth.php?action=login" method="POST">
        <input type="text" name="login" placeholder="Login" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <?php
        if (isset($_SESSION["error_message"]))
        {
            echo "<p>{$_SESSION['error_message']}</p>";
            unset($_SESSION["error_message"]);
        }
    ?>
    <a href="register.php">Don't have an account? Register</a>
    <a href="forgot-password.php">Forgot password?</a>
</div>