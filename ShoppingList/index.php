<?php

// Allow Requests
header("Access-Conrol_Allow-Origin: *");
header("Content-Type: application/json");

require "db.php";

// Get the Request URI
$request = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Remove Query
$request = strtok($request, '?');


// Routing
if ($request === '/ShoppingList/index.php' && $method === 'GET')
{
    $stmt = $pdo->prepare("SELECT * FROM stores");
    $stmt->execute();
    
    $stores = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($stores);
    exit;
} 

// Default- Route Not Found
echo json_encode(["error" => "Route Not Found"]);