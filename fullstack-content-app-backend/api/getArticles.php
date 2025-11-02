<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "../db.php";

$sql = "SELECT * FROM articles";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $articles = [];
    while($row = $result->fetch_assoc()) {
        $articles[] = $row;
    }
    echo json_encode(["items" => $articles]);
} else {
    echo json_encode(["items" => []]);
}

$conn->close();
?>
