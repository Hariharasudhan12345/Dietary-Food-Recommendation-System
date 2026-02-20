<?php
header("Access-Control-Allow-Origin: http://localhost:3000"); // Allow requests from localhost:3000
header("Access-Control-Allow-Methods: POST, GET, OPTIONS"); // Allow POST, GET, and OPTIONS methods
header("Access-Control-Allow-Headers: Content-Type"); // Allow specific headers

header('Content-Type: application/json');

// Database connection
$servername = "localhost";
$username = "root";
$password = "rdbms";
$dbname = "dietary_app"; // Replace with your actual database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(["error" => "Database connection failed: " . $conn->connect_error]);
    exit();
}

// Retrieve and sanitize input
if (isset($_POST['username']) && isset($_POST['password'])) {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    // Basic validation (You can add more validation for username and password format)
    if (empty($user) || empty($pass)) {
        echo json_encode(["error" => "Username and password are required."]);
        exit();
    }

    // Query to check if the user exists
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verify password (Use password_verify if password is hashed)
        if (password_verify($pass, $row['password'])) {
            // Return success message and user's email
            echo json_encode([
                "message" => "Login successful",
                "email" => $row['email'] // Assuming `email` is a column in your `users` table
            ]);
        } else {
            echo json_encode(["error" => "Invalid username or password"]);
        }
    } else {
        echo json_encode(["error" => "User not found"]);
    }

    $stmt->close();
} else {
    echo json_encode(["error" => "Username and password are required."]);
}

$conn->close();
?>
