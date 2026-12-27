
<?php

require_once __DIR__ . "/auth.php";

// Allow POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// Destroy user session
logoutUser();

// Redirect to login page
header("Location: login.html");
exit;

?>
