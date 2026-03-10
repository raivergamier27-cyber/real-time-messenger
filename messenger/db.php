<?php
$conn = new mysqli("localhost", "root", "", "messenger_db");
if ($conn->connect_error) {
    header('Content-Type: application/json');
    die(json_encode(["error" => "DB Connection Failed"]));
}
?>