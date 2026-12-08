
<?php

// Allow React frontend to access this API
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle browser preflight requests
if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

require_once __DIR__ . "/../config/db.php";

// Only GET requests are allowed
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Only GET requests are allowed"
    ]);

    exit;
}

// Fetch properties from database
$sql = "SELECT * FROM properties ORDER BY created_at DESC";

$result = $conn->query($sql);

$properties = [];

if ($result) {

    while ($row = $result->fetch_assoc()) {
        $properties[] = $row;
    }

    echo json_encode([
        "success" => true,
        "properties" => $properties
    ]);
} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Failed to fetch properties"
    ]);
}

$conn->close();

?>
