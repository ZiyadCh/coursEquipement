
<?php
include 'connexion.php';

include 'index.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$id = $_GET['id'];
$sql = "SELECT * FROM equipement WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<head>
    <link rel="stylesheet" href="form.css">
</head>

		<div class="editpage">
<form action="editEq.php" method="POST">
    <input type="hidden" name="eqfid" value="<?= $row['id'] ?>">

    <div class="form-group">
        <label>Nom</label>
        <input type="text" name="eqfnom" value="<?= $row['nom'] ?>" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Type</label>
        <input type="text" name="eqftype" value="<?= $row['type'] ?>" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Quantite</label>
        <input type="number" name="eqfquantite" value="<?= $row['quantite'] ?>" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Disponible</label>
        <input type="text" name="eqfdisponible" value="<?= $row['disponible'] ?>" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Etat</label>
        <input type="text" name="eqfetat" value="<?= $row['etat'] ?>" class="form-control" required>
    </div>

    <button type="submit">Save</button>
</form>
		</div>