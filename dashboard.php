<?php
session_start();
include "../config/database.php";

$demandes = $pdo->query("SELECT * FROM demandes")->fetchAll();
$total = count($demandes);
?>
<link rel="stylesheet" href="../public/assets/css/style.css">
<link rel="stylesheet" href="../public/assets/css/sidebar.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<?php include "sidebar.php"; ?>
<div class="content">

<h1>Tableau de Bord</h1>

<div class="row">

<div class="col-md-4">
<div class="card p-3 shadow">
<h3>Total demandes</h3>
<h1><?= $total ?></h1>
</div>
</div>

</div>
<br> <br><br> <br>
<hr>

<table class="table table-striped">
<thead>
<tr>

<th>Nom</th>
<th>Tel</th>
<th>Inten.</th>

<th>Statut</th>
<th>Action</th>
<th>Date</th>
</tr>
</thead>

<tbody>

<?php foreach($demandes as $d): ?>
<tr>

<td><?= $d['nom'] ?></td>

<td><?= $d['telephone'] ?></td>
<td><?= $d['intention'] ?></td>

<td>

<?php

if($d['statut']=="confirmée"){

    echo "<span style='color:green;font-weight:bold'>
    Confirmée
    </span>";

}else{

    echo "<span style='color:orange;font-weight:bold'>
    En attente
    </span>";

}

?>

</td>

<td>
    <a href="../admin/confirm.php?id=<?= $d['id'] ?>">
Confirmer paiement
</a>

<td><?= $d['created_at'] ?></td>
</tr>

<?php endforeach; ?>

</tbody>
</table>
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
