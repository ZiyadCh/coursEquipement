<?php

include 'connexion.php';
$sql = "delete from cours";
if ($conn->query($sql) === TRUE) {
    echo "Tous les cours ont été supprimés avec succès.";
} else {
    echo "Erreur : " . $conn->error;
}