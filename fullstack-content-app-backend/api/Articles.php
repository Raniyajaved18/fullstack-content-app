<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$articles = [
  ["id" => 1, "title" => "First Article"],
  ["id" => 2, "title" => "Second Article"]
];

echo json_encode($articles);
?>