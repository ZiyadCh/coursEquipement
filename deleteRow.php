
<?php
require "connexion.php";
$sql = "DELETE FROM cours WHERE id='".$_GET['id']."' ";
$conn->query($sql);
header("Location: index.php"); 
exit;
?>