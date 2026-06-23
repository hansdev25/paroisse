<?php
include "../config/database.php";

$stmt = $pdo->prepare("
INSERT INTO demandes
(nom, telephone, email, type_demande, autre_demande, intention, date_messe, montant)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->execute([
$_POST['nom'],
$_POST['telephone'],
$_POST['email'],
$_POST['type_demande'],
$_POST['autre_demande'],
$_POST['intention'],
$_POST['date_messe'],
2000
]);

echo "Demande envoyée avec succès";
