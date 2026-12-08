<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

require_once __DIR__ . "/../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Only POST requests are allowed"
    ]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid request data"
    ]);
    exit;
}

$title = trim($data["title"] ?? "");
$location = trim($data["location"] ?? "");
$price = floatval($data["price"] ?? 0);
$category = $data["category"] ?? "Buy";
$area = trim($data["area"] ?? "");
$description = trim($data["description"] ?? "");
$image = trim($data["image"] ?? "");

$bedroomText = $data["bedrooms"] ?? "2 BHK";
$bathroomText = $data["bathrooms"] ?? "2 Baths";

$bedrooms = preg_match('/\d+/', $bedroomText, $matches)
    ? intval($matches[0]) : null;

$bathrooms = preg_match('/\d+/', $bathroomText, $matches)
    ? intval($matches[0]) : null;

$propertyType = ($bedroomText === "Office")
    ? "Office" : "Apartment";

$userId = isset($data["user_id"]) && intval($data["user_id"]) > 0
    ? intval($data["user_id"]) : null;

if (
    $title === "" ||
    $location === "" ||
    $price <= 0 ||
    $area === "" ||
    $description === ""
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please fill all required fields"
    ]);
    exit;
}

if (!in_array($category, ["Buy", "Rent", "Commercial"], true)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid property category"
    ]);
    exit;
}

$sql = "INSERT INTO properties
(user_id, title, location, price, property_type, category,
bedrooms, bathrooms, area, description, image)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Failed to prepare database query"
    ]);
    exit;
}

$stmt->bind_param(
    "issdssiisss",
    $userId,
    $title,
    $location,
    $price,
    $propertyType,
    $category,
    $bedrooms,
    $bathrooms,
    $area,
    $description,
    $image
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Property added successfully",
        "property_id" => $stmt->insert_id
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to add property"
    ]);
}

$stmt->close();
$conn->close();
