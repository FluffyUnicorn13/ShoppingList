<?php

$host = "localhost";
$dbname = "Shopping List";
$username = "root";
$password = "";

try 
{
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}    
catch (Exception $ex) 
{
    echo json_encode(["error" => "Database connection failed."]);
    exit;
}
