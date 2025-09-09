<?php

require_once "./database/connection.php";

function getUser($userId)
{
    global $conn;

    $userSql = "SELECT * FROM users WHERE user_id = :id";

    $userStmt = $conn->prepare($userSql);

    $userStmt->execute([
        ":id" => $userId
    ]);

    $user = $userStmt->fetch(PDO::FETCH_ASSOC);

    return $user;
}