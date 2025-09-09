<?php
require_once "../database/connection.php";

session_start();

$action = $_GET["action"];

switch ($action)
{
    case "login":
        login();
        break;
    case "register":
        register();
        break;
    case "logout":
        logout();
        break;
}

function login()
{
    global $conn;

    $login = $_POST["login"];
    $password = $_POST["password"];

    $loginExistsSql = "SELECT * FROM users WHERE login = :a";

    $loginExistsStmt = $conn->prepare($loginExistsSql);

    $loginExistsStmt->execute([
        ":a" => $login
    ]);

    $user = $loginExistsStmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $_SESSION["error_message"] = "Login and password do not match.";
        header("Location: /login.php");
        exit;
    }

    $hashPassword = $user["password"];

    if (password_verify($password, $hashPassword))
    {
        $_SESSION["user_id"] = $user["user_id"];
        header("Location: /account.php");
        exit;
    }

    $_SESSION["error_message"] = "Login and password do not match.";
    header("Location: /login.php");
    exit;
}

function register()
{
    global $conn;

    $login = $_POST["login"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    $loginExistsSql = "SELECT * FROM users WHERE login = :a";

    $loginExistsStmt = $conn->prepare($loginExistsSql);

    $loginExistsStmt->execute([
        ":a" => $login
    ]);

    $loginExistsValue = $loginExistsStmt->fetch();

    if ($loginExistsValue)
    {
        $_SESSION["error_message"] = "Specified logic is already in use.";
        header("Location: /register.php");
        exit;
    }

    $emailExistsSql = "SELECT * FROM users WHERE email = :a";

    $emailExistsStmt = $conn->prepare($emailExistsSql);

    $emailExistsStmt->execute([
        ":a" => $email
    ]);

    $emailExistsValue = $emailExistsStmt->fetch();

    if ($emailExistsValue)
    {
        $_SESSION["error_message"] = "Specified email is already in use.";
        header("Location: /register.php");
        exit;
    }

    if ($password !== $confirmPassword)
    {
        $_SESSION["error_message"] = "Passwords do not match.";
        header("Location: /register.php");
        exit;
    }

    $sql = "INSERT INTO users (login, email, password) VALUES (:a, :b, :c);";

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":a" => $login,
        ":b" => $email,
        ":c" => $hashedPassword
    ]);

    $_SESSION["success_message"] = "Account created successfully!";

    header("Location: /register.php");
    exit;
}

function logout()
{
    unset($_SESSION["user_id"]);
    header("Location: /index.php");
    exit;
}