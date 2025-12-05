
<?php
include 'connexion.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$id = $_GET['id'];

$sql = "SELECT * FROM equipement WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<form action="editEq.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    <div class="form-group">
        <label>Nom</label>
        <input type="text" name="nom" value="<?= $row['nom'] ?>" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Type</label>
        <input type="text" name="type" value="<?= $row['type'] ?>" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Quantite</label>
        <input type="number" name="quantite" value="<?= $row['quantite'] ?>" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Disponible</label>
        <input type="text" name="disponible" value="<?= $row['disponible'] ?>" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Etat</label>
        <input type="text" name="etat" value="<?= $row['etat'] ?>" class="form-control" required>
    </div>

    <input type="submit" value="Save" class="btn btn-primary">
</form>