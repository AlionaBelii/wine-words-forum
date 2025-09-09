<?php
require_once "../database/connection.php";

$action = $_GET["action"];

switch ($action)
{
    case "create":
        createCategory();
        break;
}

function createCategory()
{
    global $conn;

    $nameRo = $_POST["name_ro"];
    $nameRu = $_POST["name_ru"];

    $createSQL = "INSERT INTO categories (name_ro, name_ru) VALUES (:a, :b);";

    $stmt = $conn->prepare($createSQL);

    $stmt->execute([
        ":a" => $nameRo,
        ":b" => $nameRu
    ]);

    header("Location: /dashboard-categories.php");
    exit;
}