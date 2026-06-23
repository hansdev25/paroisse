<?php


include("../config/database.php");




?>
<?php
session_start();


?>
<link rel="stylesheet" href="../public/assets/css/style.css">
<link rel="stylesheet" href="../public/assets/css/sidebar.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>form {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    max-width: 500px;
    margin: auto;
}

/* INPUT */

input,
select,
textarea {

    width: 100%;
    padding: 12px;
    margin-top: 12px;

    border-radius: 6px;
    border: 1px solid #ccc;

    font-size: 15px;

    transition: 0.2s;

}

/* INPUT FOCUS */

input:focus,
select:focus,
textarea:focus {

    border-color: #0d6efd;
    outline: none;

}</style>

<p></p>

 <br> <br> <br> <br><br> <br> 


<form action="dashboard.php"
method="POST">

<br>
<h1>Connexion</h1>
<input type="text"
name="nom"
placeholder="Nom utilisateur"
required> <br> <br>

<input type="password"
name="password"
placeholder="Mot de passe"
required> <br> <br>

<button class="btn-primary" type="submit">

Se connecter

</button>

</form>

