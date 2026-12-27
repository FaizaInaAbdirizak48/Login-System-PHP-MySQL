
<?php

require_once __DIR__ . "/auth.php";

// Return JSON responses
header("Content-Type: application/json");

// Accept POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);
    exit;
}

// Get requested action
$action = $_POST["action"] ?? "";

// Get username and password
$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";

// Process registration
if ($action === "register") {

    $result = registerUser($conn, $username, $password);

    echo json_encode($result);
    exit;
}

// Process login
if ($action === "login") {

    $result = loginUser($conn, $username, $password);

    echo json_encode($result);
    exit;
}

// Process logout
if ($action === "logout") {

    logoutUser();

    echo json_encode([
        "success" => true,
        "message" => "Logged out successfully."
    ]);
    exit;
}

// Invalid action
http_response_code(400);

echo json_encode([
    "success" => false,
    "message" => "Unknown action."
]);

?>
