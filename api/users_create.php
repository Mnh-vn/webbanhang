<?php
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$sql = "INSERT INTO users (role_id, username, password, email, phone, address, created_at)
        VALUES (:role_id, :username, :password, :email, :phone, :address, NOW())";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":role_id" => $data["role_id"],
    ":username" => $data["username"],
    ":password" => password_hash($data["password"], PASSWORD_BCRYPT),
    ":email" => $data["email"] ?? null,
    ":phone" => $data["phone"] ?? null,
    ":address" => $data["address"] ?? null
]);

echo json_encode(["success" => true]);
