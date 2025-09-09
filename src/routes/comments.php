<?php

session_start();

require_once "../database/connection.php";

$action = $_GET["action"];

switch ($action)
{
    case "create":
        createComment();
        break;
    case "reply":
        createReply();
        break;
}

function createComment()
{
    global $conn;

    $description = $_POST["description"];
    $userId = $_POST["user_id"];
    $postId = $_POST["post_id"];

    $authUserId = $_SESSION["user_id"];

    if ($authUserId != $userId)
    {
        die("Action forbidden.");
        exit;
    }

    $sql = "INSERT INTO comments (description, user_id, post_id) VALUES (:a, :b, :c);";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":a" => $description,
        ":b" => $userId,
        ":c" => $postId
    ]);

    header("Location: /post.php?id={$postId}");
    exit;
}

function createReply()
{
    global $conn;

    $postId = $_POST["post_id"];
    $parentCommentId = $_POST["parent_comment_id"];
    $description = $_POST["description"];
    $userId = $_SESSION["user_id"];

    $sql = "INSERT INTO comments (description, post_id, parent_comment_id, user_id) VALUES (:a, :b, :c, :d);";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":a" => $description,
        ":b" => $postId,
        ":c" => $parentCommentId,
        ":d" => $userId
    ]);

    header("Location: /post.php?id={$postId}");
    exit;
}