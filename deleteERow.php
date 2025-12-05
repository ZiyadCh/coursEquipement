<?php
include "connexion.php";
$s = "DELETE FROM assosiation WHERE cour_id = '".$_GET['id']."'";
$conn->query($s);
$sql = "DELETE FROM equipement WHERE id='".$_GET['id']."' ";
$conn->query($sql);
header("Location: index.php"); 
exit;
?>