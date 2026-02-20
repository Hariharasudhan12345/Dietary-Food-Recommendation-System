<?php
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Database connection settings
$host = "localhost";    // Database host
$user = "root";         // Database username
$password = "rdbms";    // Database password
$dbname = "dietary_app"; // Database name

// Create connection to the database
$conn = new mysqli($host, $user, $password, $dbname);

// Check if the connection is successful
if ($conn->connect_error) {
    // If there's an error, send a JSON response with the error message
    die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
}

// Check if the 'email' parameter is present in the request
if (isset($_GET['email']) && !empty($_GET['email'])) {
    $email = $_GET['email'];

    // Prepare the SQL query using prepared statements
    $sql = "SELECT id, recipe_name, date FROM recipes WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // Bind the email parameter to the prepared statement
        $stmt->bind_param("s", $email);

        // Execute the prepared statement
        $stmt->execute();

        // Fetch the results into an associative array
        $result = $stmt->get_result();
        $recipes = [];

        while ($row = $result->fetch_assoc()) {
            $recipes[] = $row;
        }

        // Send the data as JSON
        echo json_encode($recipes);

        // Close the statement
        $stmt->close();
    } else {
        // If statement preparation fails, send an error
        echo json_encode(['error' => 'Failed to prepare the SQL statement']);
    }
} else {
    // If the email parameter is missing, return an error
    echo json_encode(['error' => 'Email parameter is missing']);
}

// Close the database connection
$conn->close();
?>
