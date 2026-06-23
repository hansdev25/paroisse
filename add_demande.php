<?php
include "config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $pdo->prepare("
INSERT INTO demandes
(nom, telephone, email, type_demande, autre_demande, intention, date_messe, montant)
VALUES (?,?,?,?,?,?,?,?)
");

$stmt->execute([
$data['nom'],
$data['telephone'],
$data['email'],
$data['type_demande'],
$data['autre_demande'],
$data['intention'],
$data['date_messe'],
2000
]);

echo json_encode(["status"=>"success"]);
