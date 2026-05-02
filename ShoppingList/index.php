<?php

// Allow Requests
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

require "db.php";

// Get the Request URI
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];


// Routing
if ($request === '/ShoppingList/index.php/api/stores' && $method === 'GET')
{
    $stmt = $pdo->prepare("SELECT * FROM stores");
    $stmt->execute();
    
    $stores = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($stores);
    exit;
} 

// Add Store
if ($request === '/ShoppingList/index.php/api/stores' && $method === 'POST')
{
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['name']))
    {
        echo json_encode(["error" => "Name is required!"]);
        exit;
    }
    
    $stmt = $pdo->prepare("INSERT INTO stores (name) VALUES (:name)");
    $stmt->execute
            ([
                "name" => $data['name']
            ]);
    
    echo json_encode
    ([
        "message" => "Store Added Successfully!"
    ]);
    exit;
}
    // GET Items
    if (preg_match('#^/ShoppingList/index.php/api/stores/(\d+)/items$#', $request, $matches)&& $method === 'GET')
    {
        $store_id = $matches[1];
        
        $stmt = $pdo->prepare("SELECT
                                id AS id,
                                name AS name,
                                quantity AS quantity,
                                checked AS checked
                 FROM items WHERE store_id = :store_id");
        $stmt->execute
                ([
                    "store_id" => $store_id
                ]);
        
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode($items);
        exit;
    }
    
//Add Items
if (preg_match('#^/ShoppingList/index.php/api/stores/(\d+)/items$#', $request, $matches) && $method === 'POST') 
{
    $store_id = $matches[1];
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['name']))
    {
        echo json_encode(["error" => "Name Is Required!"]);
        exit;
    }
    
    $stmt = $pdo->prepare(" 
                INSERT INTO items (store_id, name, quantity)
                VALUES (:store_id, :name, :quantity)
            ");
    
    $stmt->execute
            ([
                "store_id" => $store_id,
                "name" => $data['name'],
                "quantity" => $data['quantity'] ?? 1
            ]);
    
    echo json_encode(["message" => "Item Added!"]);
    exit;
}

// Item Checkbox
if (preg_match('#^/ShoppingList/index.php/api/items/(\d+)$#', $request, $matches) && $method === 'PUT')
{
    $id = $matches[1];
    $data = json_decode(file_get_contents("php://input"), true);
    
    $stmt = $pdo->prepare("
        UPDATE items
        SET checked = :checked
        WHERE id = :id
        ");
    
    $stmt->execute([
        "checked" => $data['checked'] ?? 0,
        "id" => $id
    ]);
    
    echo json_encode(["message" => "Item Updated!"]);
    exit;
}

// Delete Store
if (preg_match('#^/ShoppingList/index.php/api/stores/(\d+)$#', $request, $matches) && $method === 'DELETE')

{
    $id = $matches[1];
    
    $stmt = $pdo->prepare("DELETE FROM stores WHERE id = :id");
    $stmt->execute
            ([
                "id" => $id
            ]);
    
    echo json_encode
    ([
        "message" => "Store Deleted!"
    ]);
    
    exit;
}  

// Delete Item
if (preg_match('#^/ShoppingList/index.php/api/items/(\d+)$#', $request, $matches) && $method === 'DELETE')
{
    $id = $matches[1];
    
    $stmt = $pdo->prepare("DELETE FROM items WHERE id = :id");
    $stmt->execute([
        "id" => $id
    ]);
    
    echo json_encode(["message" => "Item Deleted!"]);
    exit;
}
// Default- Route Not Found
echo json_encode(["error" => "Route Not Found"]);