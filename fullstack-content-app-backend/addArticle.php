<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

$conn = new mysqli("localhost", "root", "", "fullstack_content_app");

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

$data = json_decode(file_get_contents("php://input"), true);

$title = $conn->real_escape_string($data["title"]);
$excerpt = $conn->real_escape_string($data["excerpt"]);

if (empty($title) || empty($excerpt)) {
    echo json_encode(["success" => false, "message" => "All fields are required"]);
    exit;
}

$sql = "INSERT INTO articles (title, excerpt) VALUES ('$title', '$excerpt')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["success" => true, "message" => "Article added successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Error: " . $conn->error]);
}

$conn->close();
?>
