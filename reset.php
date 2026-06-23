<?php
 include  "../config/database.php";
 
 $pdo->query("
 TRUNCATE TABLE demandes");
 header("Location: dashboard.php");
 ?>