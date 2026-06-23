
<link rel="stylesheet" href="../public/assets/css/style.css">
<link rel="stylesheet" href="../public/assets/css/sidebar.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<?php include "sidebar.php"; ?>
<div class="content">
<br><br><br><br>
<h1>Modifier le Montant <br> de la demande</h1> <br><br>
<form action="price.php" method="POST">

<input type="number"
name="price"
placeholder="Nouveau prix">

<button type="submit">
Changer le prix
</button></form> <br><br> <br><br>

<h1>Suppression des <br> enciennes demandes</h1> <br>
<a href="reset.php" 
onclick="return confirm ('Attention ! Voulez vous vraiment supprimer toute les demandes ?')">
 <button class="btn-primary " type="submit">Supprimer Demandes </button></a>
</div>





