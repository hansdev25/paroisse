<?php

include "../config/database.php";

$pdo->query("
UPDATE settings
SET site_status='ferme',
last_stop=NOW()
");

header("Location: dashboard.php");

?>