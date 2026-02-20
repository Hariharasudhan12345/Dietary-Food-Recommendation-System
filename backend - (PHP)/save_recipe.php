<?php
// Set headers for cross-origin requests (CORS)
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

// Database connection
$servername = "localhost";
$username = "root";
$password = "rdbms";
$dbname = "dietary_app"; // Replace with your actual database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(["success" => false, "error" => "Database connection failed: " . $conn->connect_error]);
    exit();
}

// Get input data
$data = json_decode(file_get_contents('php://input'), true);

// Validate input
if (isset($data['userEmail']) && isset($data['recipeName'])) {
    $email = $conn->real_escape_string($data['userEmail']);
    $recipeName = $conn->real_escape_string($data['recipeName']);
    $date = date('Y-m-d H:i:s'); // Get the current date and time

    // Insert query to save the recipe
    $sql = "INSERT INTO recipes (email, recipe_name, date) VALUES ('$email', '$recipeName', '$date')";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(["success" => true, "message" => "Recipe saved successfully"]);
    } else {
        echo json_encode(["success" => false, "error" => "Error: " . $conn->error]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Invalid input"]);
}

// Close the database connection
$conn->close();
?>
