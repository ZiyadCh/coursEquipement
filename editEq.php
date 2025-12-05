
<?php
include "connexion.php";
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$id = $_POST["id"];
$nom = $_POST["nom"];
$type = $_POST["type"];
$quantite = $_POST["quantite"];
$disponible = $_POST["disponible"];
$etat = $_POST["etat"];

$sql = "UPDATE equipement SET nom='$nom',type='$type', quantite='$quantite',disponible='$disponible', etat='$etat' WHERE id=$id";

$conn->query($sql);

header("Location: index.php");
exit;
?>