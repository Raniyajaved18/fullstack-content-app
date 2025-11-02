<?php
header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);
if (!$input || empty($input['title']) || empty($input['body'])) {
  http_response_code(422);
  echo json_encode(['errors'=>'title and body required']);
  exit;
}
// Here just simulate creation and return the new article
$new = [
  'id' => rand(100,999),
  'title' => $input['title'],
  'excerpt' => $input['excerpt'] ?? '',
  'body' => $input['body'],
  'tags' => $input['tags'] ?? '',
  'publish_date' => $input['publish_date'] ?? date('Y-m-d')
];
http_response_code(201);
echo json_encode($new);
