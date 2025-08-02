<?php

$connection = new mysqli("localhost", "root", "bassem123admin", "fcs_64");
header("Content-Type: application/json");
if ($connection->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Connection failed"]);
    exit;
} else {
    echo json_encode(["status" => "connected to database"]);
}
