
<?php

require_once __DIR__ . "/database/db.php";

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// ========================================
// 1. REGISTER USER
// ========================================

function registerUser($conn, $username, $password) {

    $username = trim($username);

    if (strlen($username) < 3 || strlen($username) > 50) {
        return [
            "success" => false,
            "message" => "Username must be between 3 and 50 characters."
        ];
    }

    if (strlen($password) < 8) {
        return [
            "success" => false,
            "message" => "Password must contain at least 8 characters."
        ];
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {

        $sql = "INSERT INTO users (username, password)
                VALUES (:username, :password)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":username" => $username,
            ":password" => $hashedPassword
        ]);

        return [
            "success" => true,
            "message" => "Registration successful!"
        ];

    } catch (PDOException $e) {

        if ($e->getCode() == "23000") {
            return [
                "success" => false,
                "message" => "Username already exists."
            ];
        }

        return [
            "success" => false,
            "message" => "Registration failed."
        ];
    }
}


// ========================================
// 2. LOGIN USER
// ========================================

function loginUser($conn, $username, $password) {

    $sql = "SELECT * FROM users
            WHERE username = :username
            LIMIT 1";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":username" => trim($username)
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];

        // Record last activity for 15-minute timeout
        $_SESSION["last_activity"] = time();

        return [
            "success" => true,
            "message" => "Login successful!"
        ];
    }

    return [
        "success" => false,
        "message" => "Invalid username or password."
    ];
}


// ========================================
// 3. LOGOUT USER
// ========================================

function logoutUser() {

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {

        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
}


// ========================================
// 4. CHECK LOGIN STATUS
// ========================================

function isLoggedIn() {

    return isset($_SESSION["user_id"]);
}


// ========================================
// 5. CHECK ADMIN ROLE
// ========================================

function isAdmin() {

    return isLoggedIn() &&
           isset($_SESSION["role"]) &&
           $_SESSION["role"] === "admin";
}

?>
