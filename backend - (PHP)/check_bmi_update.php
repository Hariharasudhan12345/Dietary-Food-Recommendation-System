<?php
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Database connection
$servername = "localhost";
$username = "root";
$password = "rdbms";
$dbname = "dietary_app";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "error" => "Database connection failed"]);
    exit();
}

// Get email from query parameters
$email = isset($_GET['email']) ? $_GET['email'] : null;

if (!$email) {
    echo json_encode(["success" => false, "error" => "Email is required"]);
    $conn->close();
    exit();
}

// Query to fetch the most recent BMI entry for the user
$sql = "SELECT MAX(date) AS last_update_date FROM health_data WHERE user_email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);

if ($stmt->execute()) {
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $lastUpdateDate = $row['last_update_date'];

        if ($lastUpdateDate) {
            $lastUpdate = new DateTime($lastUpdateDate);
            $currentDate = new DateTime();
            $interval = $currentDate->diff($lastUpdate)->days;

            if ($interval >= 7) {
                // If last update was more than 7 days ago
                echo json_encode([
                    "success" => true,
                    "needsUpdate" => true,
                    "lastUpdate" => $lastUpdateDate,
                    "message" => "It has been over 7 days since your last BMI update."
                ]);
            } else {
                // If last update was within the last 7 days
                echo json_encode([
                    "success" => true,
                    "needsUpdate" => false,
                    "lastUpdate" => $lastUpdateDate,
                    "message" => "Your BMI data is up to date."
                ]);
            }
        } else {
            // No BMI data found for the user
            echo json_encode([
                "success" => true,
                "needsUpdate" => true,
                "newUser" => true,
                "message" => "No BMI data found. Please update your health details."
            ]);
        }
    } else {
        echo json_encode(["success" => false, "error" => "User not found in the database"]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Failed to execute query"]);
}

$stmt->close();
$conn->close();
?>
