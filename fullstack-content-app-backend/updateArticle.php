<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['id']) && isset($data['title']) && isset($data['excerpt'])) {
    $id = $data['id'];
    $title = $data['title'];
    $excerpt = $data['excerpt'];

    $sql = "UPDATE articles SET title='$title', excerpt='$excerpt' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["message" => "Article updated successfully"]);
    } else {
        echo json_encode(["error" => $conn->error]);
    }
} else {
    echo json_encode(["error" => "Missing fields"]);
}
?>
