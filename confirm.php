<?php

include "../config/database.php";

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    $sql = "UPDATE demandes 
            SET statut='confirmée' 
            WHERE id=$id";

    if($pdo->query($sql)){

        header("Location: dashboard.php?success=1");
        exit();

    }else{

        echo "Erreur SQL : " . $pdo->error;

    }

}else{

    echo "ID introuvable";

}

