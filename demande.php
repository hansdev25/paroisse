<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/css/mobile.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../public/assets/css/style.css">
<link rel="stylesheet" href="../public/assets/css/sidebar.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

</head>

<body>

<div class="topbar">
    <div>
        <h2>Demande de Messe</h2>
        
    </div>
    <div class="logo"><img src="../storage/uploads/jm.jpg"></div>
    
</div>

<!-- HERO CARD -->
<div class="hero-card">
   
    <p>Les demandes de messe se font jusqu 'au <br>  <br> Samedi à 17H 30 </p>

    <a href="index.php" class="btn-primary">
        
       Retour à l'accueil
    </a>
</div>
<?php

include "../config/database.php";

$settings = $pdo->query("
SELECT * FROM settings LIMIT 1
")->fetch();

if($settings['site_status']=="ferme"){

die("
<h2 style='color:red;text-align:center'>
Les demandes de messe sont actuellement fermées
</h2>
");

}

?>
<div class="hero-card">

<form action="save.php" method="POST">
   
<select class="input" name="civilite">
<option value="">Civilité</option>
 <option>Mr.</option> 
<option>Mme.</option> 
<option>Mlle.</option>  </select>  <br> <br>
<input class="input" name="nom" placeholder="Nom complet"> <br> <br>

<input class="input" name="telephone" placeholder="Numero du payement ici, Obligatoire"> <br> <br>

<select class="input" name="type_demande">
<option value="">Intention</option>
<option>Action de grâce</option>
<option>Repos éternel</option>
<option>Protection</option>
<option>Assistance</option>
<option>Autre</option>
</select> <br> <br>

<textarea class="input" name="intention" placeholder="Veuillez saisir  le contenu de votre intension"></textarea>

<input type="date" class="input" name="date_messe">

<button class="btn-primary" type="submit">Confirmer</button>

</form>

</div>
<!-- BOTTOM NAV -->

<div class="bottom-nav">

    <a href="index.php" class="active">🏠</a>
    

    
    <a href="../admin/login.php">⚙️</a>

</div>
</body>
</html>
