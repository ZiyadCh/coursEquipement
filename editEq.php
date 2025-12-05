
<?php
include "connexion.php";
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$id = $_POST["eqfid"];
$nom = $_POST["eqfnom"];
$type = $_POST["eqftype"];
$quantite = $_POST["eqfquantite"];
$disponible = $_POST["eqfdisponible"];
$etat = $_POST["eqfetat"];

$sql = "UPDATE equipement SET nom='$nom',type='$type', quantite='$quantite',disponible='$disponible', etat='$etat' WHERE id=$id";

$conn->query($sql);

header("Location: index.php");
exit;
?>