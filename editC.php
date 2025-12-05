<?php
include "connexion.php";
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


$id = $_POST["id"];
$fnameCour = $_POST["fnom"];
$fcatCour = $_POST["fcategorie"];
$fdureCour = $_POST["fduree"];
$fdateCour = $_POST["fdate"];
$fmaxCour = $_POST["fnbrm_participant"];
$fhCour = $_POST["fheure"];
$sql = "update cours set nom= '$fnameCour' ,date='$fdateCour', heure ='$fhCour', duree ='$fdureCour', nbrm_participant = '$fmaxCour', categorie = '$fcatCour' where id = $id";

$conn->query($sql);

header("Location: index.php");
exit;
