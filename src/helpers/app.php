<?php

require_once "./database/connection.php";

function getAll($tableName)
{
    global $conn;

    $sql = "SELECT * FROM $tableName";

    $stmt = $conn->prepare($sql);

    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $result;
}

function getAllBySQL($sql)
{
    global $conn;

    $stmt = $conn->prepare($sql);

    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $result;
}

function getById($sql)
{
    global $conn;

    $stmt = $conn->prepare($sql);

    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result;
}