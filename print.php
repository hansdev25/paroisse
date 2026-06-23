<?php

include "../config/database.php";

$settings = $pdo->query("
SELECT * FROM settings LIMIT 1
")->fetch();

$last_stop = $settings['last_stop'];

$result = $pdo->query("
SELECT * FROM demandes
WHERE created_at >= '$last_stop'
");

?>
<?php
session_start();


$demandes = $pdo->query("SELECT * FROM demandes")->fetchAll();
$total = count($demandes);
?>
<link rel="stylesheet" href="../public/assets/css/style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<h2>Demandes de la semaine </h2>



<div class="">



<div class="row">

<div class="col-md-4">
<div class="card p-3 shadow">

</div>
</div>

</div>

<hr>

<table class="table table-striped">
<thead>
<tr>
<th>#</th>

<th>Statut</th>
<th>Nom</th>
<th>type</th>
<th>Intention</th>



</tr>
</thead>

<tbody>

<?php foreach($demandes as $d): ?>
<tr>
    <td><?= $d['id'] ?></td>
   <td>
    


<?php

if($d['statut']=="confirmée"){

    echo "<span style='color:green;font-weight:bold'>
    Confirmée
    </span>";

}else{

    echo "<span style='color:red;font-weight:bold'>
    NON
    </span>";

}

?>

</td> 

<td><?= $d['civilite'] ?>  <?= $d['nom'] ?></td>
<td><?= $d['type_demande'] ?></td>
<td><?= $d['intention'] ?></td>









</tr>
<?php endforeach; ?>

</tbody>
</table>


</div>

</table>

<script>
window.print();
</script>