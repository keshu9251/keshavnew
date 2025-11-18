<?php
date_default_timezone_set("Asia/Kolkata");


header("Content-Type: application/json");

// Check if id parameter is present
if (!isset($_GET['id'])) {
    echo json_encode(["error" => "Missing parameter: id"]);
    exit;
}

$id = $_GET['id'];

// Read local JSON file
$jsonData = file_get_contents("userdata.json");
$users = json_decode($jsonData, true);

// Check if ID exists in JSON file
if (!isset($users[$id])) {
    echo json_encode(["error" => "User not found"]);
    exit;
}

// Get selected user
$user = $users[$id];

// Add login info dynamically
$loginDetails = [
    "login_time" => date("Y-m-d H:i:s"),
    "current_date" => date("Y-m-d"),
    "system_time" => date("H:i:s")
];

// API final response
$response = [
    "id" => $id,
    "username" => $user["username"],
    "device_id" => $user["device_id"],
    "country_code" => $user["country_code"],
    "user_details" => $user["user_details"],
    "login_details" => $loginDetails
];

echo json_encode($response, JSON_PRETTY_PRINT);
