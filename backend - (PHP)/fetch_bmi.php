<?php
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

$servername = "localhost";
$username = "root"; 
$password = "rdbms"; 
$dbname = "dietary_app"; 

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Connection failed: " . $conn->connect_error]));
}

// Get the request body
$input = json_decode(file_get_contents('php://input'), true);

// Check if email is provided
if (!isset($input['userEmail'])) {
    echo json_encode(["success" => false, "message" => "User email not provided."]);
    exit();
}

$userEmail = $input['userEmail'];

// Query to retrieve the most recent BMI entry for the user
$sql = "
    SELECT bmi
    FROM users
    WHERE email = ?
    
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode([
        "success" => true,
        "bmi" => $row['bmi'] // Only returning the BMI value
    ]);
} else {
    echo json_encode(["success" => false, "message" => "No BMI data found for the given email."]);
}

$stmt->close();
$conn->close();
?>
