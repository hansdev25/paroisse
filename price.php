<?php

include "../config/database.php";

$price = $_POST['price'];

$pdo->query("
UPDATE settings
SET montant_messe='$price'
");

header("Location: dashboard.php");

?>