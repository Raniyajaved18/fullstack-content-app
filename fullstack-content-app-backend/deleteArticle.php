<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['id'])) {
    $id = $data['id'];
    $sql = "DELETE FROM articles WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["message" => "Article deleted successfully"]);
    } else {
        echo json_encode(["error" => $conn->error]);
    }
} else {
    echo json_encode(["error" => "ID not provided"]);
}
?>
