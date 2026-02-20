<?php
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

$host = "localhost";
$username = "root";
$password = "rdbms"; // Replace with your database password
$database = "dietary_app";

$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Database connection failed."]));
}

// Get JSON data from the request
$data = json_decode(file_get_contents("php://input"), true);

if (isset($data["feedback"]) && isset($data["email"])) {
    $feedback = $conn->real_escape_string($data["feedback"]);
    $email = $conn->real_escape_string($data["email"]);

    // Update the feedback column in the users table where the email matches
    $query = "UPDATE users SET feedback = '$feedback' WHERE email = '$email'";

    if ($conn->query($query) === TRUE) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to save feedback."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Feedback or email not provided."]);
}

$conn->close();
?>
