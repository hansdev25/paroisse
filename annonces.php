
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Paroisse Connect</title>
<style>
    .annonce{
        margin: 70px;

    }

    .annonce-img{
        width: 300px;
        height: 305px;
        border: raduis 20px;
    }
</style>

<link rel="stylesheet" href="../public/assets/css/style.css">
<link rel="stylesheet" href="../public/assets/css/sidebar.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

</head>

<body>
    


<!-- TOP APP BAR -->
<div class="topbar">
    <div>
        <h2>Annonces paroissiales</h2>
        <p>Église Catholique</p>
    </div>
    <div class="logo"><img src="../storage/uploads/jm.jpg"></div>
    
</div>

<!-- HERO CARD -->
<div class="hero-card">
    <h1>Bienvenue 🙏</h1>
    <p>Soyez à la pointe de l'information  paroissiale</p>

    <a href="index.php" class="btn-primary">
       Retour à l'accueil
    </a>
</div> <br><br>


<?php include "../config/database.php";

$a=$pdo->query("SELECT * FROM annonces ORDER BY id DESC")->fetchAll();

foreach($a as $r){
echo "<div class='annonce'>";
echo "<h2>".$r['titre']."</h2>";
echo "<p>".$r['contenu']."</p>";
echo "<img src='../storage/uploads/".$r['image']."' class='annonce-img'>";
echo "</div>";

}
