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
    <h1>Register</h1>
    <form action="routes/auth.php?action=register" method="POST">
        <input type="text" name="login" placeholder="Login" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm password" required>
        <button type="submit">Register</button>
    </form>
    <?php
        if (isset($_SESSION["success_message"]))
        {
            echo "<p>{$_SESSION['success_message']}</p>";
            unset($_SESSION["success_message"]);
        }

        if (isset($_SESSION["error_message"]))
        {
            echo "<p>{$_SESSION['error_message']}</p>";
            unset($_SESSION["error_message"]);
        }
    ?>
    <a href="login.php">Already have an account? Login</a>
</div>