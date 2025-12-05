<?php
include 'connexion.php';
include 'index.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$id = $_GET['id'];
$sql = "SELECT * FROM cours WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<head>
    <link rel="stylesheet" href="form.css">
</head>

		<div class="editpage">
<form action="editC.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    <div class="form-group">
        <label>Nom</label>
        <input type="text" name="fnom" value="<?= $row['nom'] ?>" class="form-control" required>
    </div>
  <div class="form-group">
        <label>categorie</label>
        <input type="text" name="fcategorie" value="<?= $row['categorie'] ?>" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Date</label>
        <input type="date" name="fdate" value="<?= $row['date'] ?>" class="form-control" required>
    </div>

    <div class="form-group">
        <label>heure</label>
        <input type="time" name="fheure" value="<?= $row['heure'] ?>" class="form-control" required>
    </div>

    <div class="form-group">
        <label>duree</label>
        <input type="time" name="fduree" value="<?= $row['duree'] ?>" class="form-control" required>
    </div>

    <div class="form-group">
        <label>nbrm_participant</label>
        <input type="number" name="fnbrm_participant" value="<?= $row['nbrm_participant'] ?>" class="form-control" required>
    </div>

  

    <button type="submit">Save</button>
</form>
		</div>