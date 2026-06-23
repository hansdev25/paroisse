<?php

include "../config/database.php";

$pdo->query("
UPDATE settings
SET site_status='ouvert'
");

header("Location: dashboard.php");

?>