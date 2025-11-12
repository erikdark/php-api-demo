<?php
header('Content-Type: application/json');

$users = [
    ["id" => 1, "name" => "Alice", "email" => "alice@example.com"],
    ["id" => 2, "name" => "Erik", "email" => "erik@example.com"],
    ["id" => 3, "name" => "Bob", "email" => "bob@example.com"],
];

echo json_encode($users, JSON_PRETTY_PRINT);
?>