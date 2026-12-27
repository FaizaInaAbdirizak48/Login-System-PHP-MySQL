
<?php

require_once __DIR__ . "/auth.php";

// Check login
if (!isLoggedIn()) {
    header("Location: login.html");
    exit;
}

// Check admin role
if (!isAdmin()) {
    http_response_code(403);
    exit("Access Denied: Admins only!");
}

// Session timeout
$timeout = 900;

if (
    !isset($_SESSION["last_activity"]) ||
    (time() - $_SESSION["last_activity"]) > $timeout
) {
    logoutUser();
    header("Location: login.html?timeout=1");
    exit;
}

$_SESSION["last_activity"] = time();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="portfolio-body">

    <div class="auth-container">
        <div class="auth-card">

            <h1>Admin Panel</h1>

            <p class="subtitle">
                Welcome, Administrator!
            </p>

            <p style="text-align:center; margin-bottom:25px;">
                You have successfully accessed the admin area.
            </p>

            <button type="button" id="logoutButton">
                Logout
            </button>

        </div>
    </div>

    <script src="assets/script.js"></script>

</body>
</html>
