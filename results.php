<?php
include '../db.php';
header("Content-Type: application/json");
$result=$connection->query(" SELECT vote ,COUNT(*) as count FROM votes group by vote;");
$raw=$result->fetch_assoc();
$results = [];
while($raw){
    $results[] = $raw;
    $raw=$result->fetch_assoc();
}
echo json_encode(["status" => " got count successfully",
"data" => $results]);