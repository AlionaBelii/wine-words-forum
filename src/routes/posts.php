<?php
require_once "../database/connection.php";

session_start();

$action = $_GET["action"];

switch ($action)
{
    case "create":
        createPost();
        break;
}

function createPost()
{
    global $conn;

    $title = $_POST["title"];
    $description = $_POST["description"];
    $categoryId = $_POST["category_id"];
    $userId = $_SESSION["user_id"];

    $sql = "INSERT INTO posts (title, description, category_id, user_id) VALUES (:a, :b, :c, :d)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":a" => $title,
        ":b" => $description,
        ":c" => $categoryId,
        ":d" => $userId
    ]);

    $_SESSION["success_message"] = "Post created successfully!";
    header("Location: /index.php");
    exit;
}