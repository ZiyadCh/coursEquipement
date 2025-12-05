<?php
include 'connexion.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$eqname = $_POST["eqname"];
$type = $_POST["type"];
$quantite = $_POST["quantite"];
$disponible = $_POST["disponible"];
$etat = $_POST["etat"];

$sql = "INSERT INTO equipement (nom, type, quantite, disponible, etat) VALUES ('$eqname', '$type', '$quantite', '$disponible', '$etat')";

$conn->query($sql);

header("Location: index.php");
exit;
