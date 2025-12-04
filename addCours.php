<?php
include 'connexion.php';
$nameCour = $_POST["nameCour"];
$catCour = $_POST["catCour"];
$dureCour = $_POST["dureCour"];
$dateCour = $_POST["dateCour"];
$maxCour = $_POST["maxCour"];
$hCour = $_POST["hCour"];

$sql = "insert into cours(nom,date,heure,duree,nbrm_participant,categorie) values('$nameCour','$dateCour','$hCour','$dureCour','$maxCour','$catCour') ";
$conn->query($sql);
header("Location: index.php"); 
exit;