<?php
session_start();
include "../config/database.php";
$civilite = $_POST['civilite'];
$name = $_POST['nom'];
$phone = $_POST['telephone'];
$intention = $_POST['intention'];
$type_demande = $_POST['type_demande'];
$date = $_POST['date_messe'];


// ENREGISTREMENT
$pdo->query("
INSERT INTO demandes
(nom,telephone,intention,date_messe,civilite,type_demande,statut)

VALUES
('$name','$phone','$intention','$date','$civilite','$type_demande','en_attente')
");


$_SESSION['civilite'] = $_POST['civilite'];
$_SESSION['nom'] = $_POST['nom'];
$_SESSION['telephone'] = $_POST['telephone'];
$_SESSION['type_demande'] = $_POST['type_demande'];
$_SESSION['intention'] = $_POST['intention'];

header("Location: paiement.php");
exit();


$admin = "2250564268231";
$message =
"Nouvelle demande de messe%0A%0A".
"Nom : $name%0A".
"Téléphone : $phone%0A".
"Date : $date";

header("
Location:https://wa.me/$admin?text=$message;
");
exit();


?>




