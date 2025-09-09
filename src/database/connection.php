<?php
$host = "db";
$user = "aliona";
$port = "3306";
$password = "1234";
$db_name = "forum_php";

try {
    $conn = new PDO("mysql:host=$host;port=$port;dbname=$db_name;", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} 

catch (PDOException $e)
{
    die("Connection with database failed. Error: " . $e->getMessage());
}


?>