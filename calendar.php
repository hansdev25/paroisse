<?php include "../config/database.php"; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Paroisse Connect</title>
<style></style>

<link rel="stylesheet" href="../public/assets/css/style.css">
<link rel="stylesheet" href="../public/assets/css/sidebar.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

</head>

<body>

<!-- TOP APP BAR -->
<div class="topbar">
    <div>
        <h2>Calendrier paroissial</h2>
        <p>Église Catholique</p>
    </div>
    <div class="logo"><img src="../storage/uploads/jm.jpg"></div>
    
</div>

<!-- HERO CARD -->
<div class="hero-card">
    <h1></h1>
    <p></p>

    <a href="index.php" class="btn-primary">
        Retour 
    </a>
</div>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">

<div id="calendar"></div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

var calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
    initialView: 'dayGridMonth',
    events: 'events.php'
});

calendar.render();

});
</script> 
