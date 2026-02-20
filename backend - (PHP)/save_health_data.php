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

if ($conn->connect_error) {
    echo json_encode(["error" => "Database connection failed"]);
    exit();
}

$email = $_POST['email'];
$height = $_POST['height'];
$weight = $_POST['weight'];
$bmi = $_POST['bmi'];
$category = $_POST['category'];
$date = date('Y-m-d');

$sql_update_bmi = "UPDATE users SET bmi = ? WHERE email = ?";
$stmt_update = $conn->prepare($sql_update_bmi);
$stmt_update->bind_param("ds", $bmi, $email);

if (!$stmt_update->execute()) {
    echo json_encode(["error" => "Failed to update bmi_value in users table"]);
    $stmt_update->close();
    $conn->close();
    exit();
}
$sql = "INSERT INTO health_data (user_email, date, height, weight, bmi, category) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssddds", $email, $date, $height, $weight, $bmi, $category);

if ($stmt->execute()) {
    echo json_encode(["message" => "Data saved successfully"]);
} else {
    echo json_encode(["error" => "Failed to save data"]);
}

$stmt->close();
$conn->close();
?>
