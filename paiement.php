<?php include "../config/database.php";
session_start();
$_SESSION['nom'] = $_POST['nom'];
$_SESSION['telephone'] = $_POST['telephone'];
$_SESSION['intention'] = $_POST['intention'];




header("Location: https://pay.wave.com/m/M_ci_Vj5mXMdSlYMp/c/ci/?amount=3000.");

exit();

?>
