<?php
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$sql = "UPDATE users 
        SET role_id = :role_id,
            username = :username,
            email = :email,
            phone = :phone,
            address = :address
        WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":role_id" => $data["role_id"],
    ":username" => $data["username"],
    ":email" => $data["email"],
    ":phone" => $data["phone"],
    ":address" => $data["address"],
    ":id" => $data["id"]
]);

echo json_encode(["success" => true]);
