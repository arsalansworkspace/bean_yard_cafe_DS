
<?php

require_once "db.php";

header("Content-Type: application/json");

echo json_encode([
    "success" => true,
    "message" => "BEAN YARD CAFE database connected successfully!"
]);

