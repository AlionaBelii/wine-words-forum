<?php

require_once "./database/connection.php";

function getTableCount($column, $tableName)
{
    global $conn;

    $sql = "SELECT count($column) AS total_number FROM $tableName";

    $stmt = $conn->prepare($sql);

    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result["total_number"];
}