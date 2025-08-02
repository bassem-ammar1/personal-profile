<?php
include '../db.php';    
header("Content-Type: application/json");
$data=json_decode(file_get_contents("php://input"), true);

if(!isset($data['user_id'])){
    http_response_code(400);
    echo json_encode(["status" => "failed", "message" => "user_id is required"]);
    exit;
}

if(!isset($data['option'])){
    http_response_code(400);
    echo json_encode(["status" => "failed", "message" => "option is required"]);
    exit;
}
$user_id=$data['user_id'];
$vote=$data['option'];

$result=$connection->query("SELECT vote FROM votes WHERE user_id='$user_id'");
$raw=$result->fetch_assoc();
if(isset($raw)){
$statment=$connection->prepare("UPDATE votes SET vote=? WHERE user_id=?");
$statment->bind_param("si", $vote, $user_id);
$statment->execute();}
else{
    $stat=$connection->prepare("INSERT INTO votes (user_id, vote) VALUES (?, ?)");
    $stat->bind_param("si", $user_id, $vote);
    $stat->execute();
}
echo json_encode(["status" => "success", "message" => "Vote recorded successfully"]);  