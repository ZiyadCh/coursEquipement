<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Bootstrap CRUD Data Table for Database with Modal Form</title>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="style.css">
	<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
	<script>
		$(document).ready(function() {
			// Activate tooltip
			$('[data-toggle="tooltip"]').tooltip();

			// Select/Deselect checkboxes
			var checkbox = $('table tbody input[type="checkbox"]');
			$("#selectAll").click(function() {
				if (this.checked) {
					checkbox.each(function() {
						this.checked = true;
					});
				} else {
					checkbox.each(function() {
						this.checked = false;
					});
				}
			});
			checkbox.click(function() {
				if (!this.checked) {
					$("#selectAll").prop("checked", false);
				}
			});
		});
	</script>
</head>

<body>
	<div class="container-xl">
		<div class="table-responsive">
			<div class="table-wrapper">
				<div class="table-title">
					<div class="row">
						<div class="col-sm-6">
							<h2>Manage <b>Cours</b></h2>
						</div>
						<div class="col-sm-6">

							<a href="" class="btn btn-success" data-toggle="modal"><i class="material-icons">&#xE147;</i> <span>Export</span></a>
							<a href="#addEmployeeModal" class="btn btn-success" data-toggle="modal"><i class="material-icons">&#xE147;</i> <span>Ajouter nouveau cours</span></a>
						</div>
					</div>
				</div>
				<table class="table table-striped table-hover">
					<thead>
						<tr>

							<th>id</th>
							<th>nom</th>
							<th>Categorie</th>
							<th>Date</th>
							<th>Heure</th>
							<th>Duree</th>
							<th>Max Participants</th>
						</tr>
					</thead>
					<tbody>

						<?php
						$conn = new mysqli("localhost", "ziadphp", "Z3r0_123!", "fit");

						if ($conn->connect_error) {
							die("Erreur de connexion : " . $conn->connect_error);
						}
						$sql = "select * from cours";
						$res = $conn->query($sql);
						while ($row = $res->fetch_assoc()) {
							echo "<tr>
						<td>" . $row['id'] . "</td>
						<td>" . $row['nom'] . "</td>
						<td>" . $row['categorie'] . "</td>
						<td>" . $row['date'] . "</td>
						<td>" . $row['heure'] . "</td>
						<td>" . $row['duree'] . "</td>
						<td>" . $row['nbrm_participant'] . "</td>
						<td>
							<a href='editCform.php?id=" . $row['id'] . "' class='btn btn-info'><i class='material-icons' data-toggle='tooltip' title='Edit'>&#xE254;</i></a>
							<a href='deleteRow.php?id=" . $row['id'] . "' ><i class='material-icons' data-toggle='tooltip' title='Delete'>&#xE872;</i></a>
						</td>
					</tr>  ";
						}
						?>

					</tbody>
				</table>
			</div>
		</div>
	</div>
	<!-- Edit Modal HTML -->
	<div id="addEmployeeModal" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="addCours.php" method="POST">
					<div class="modal-header">
						<h4 class="modal-title">Add Employee</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label>Name</label>
							<input type="text" class="form-control" name="nameCour" required>
						</div>
						<div class="form-group">
							<label>Categorie</label>
							<input type="text" name="catCour" class="form-control" required>
						</div>
						<div class="form-group">
							<label>Date</label>
							<input type="date" name="dateCour">
						</div>
						<div class="form-group">
							<label>Heure</label>
							<input type="time" class="form-control" name="hCour" required>
						</div>

						<div class="form-group">
							<label>Duree</label>
							<input type="time" name="dureCour" class="form-control" required>
						</div>
						<div class="form-group">
							<label>Max participants</label>
							<input type="number" class="form-control" name="maxCour" required>
						</div>
					</div>
					<div class="modal-footer">
						<input type="button" class="btn btn-default" data-dismiss="modal" value="Cancel">
						<input type="submit" class="btn btn-success" value="Add">
					</div>
				</form>
			</div>
		</div>
	</div>
	<!-- Edit Modal HTML -->
	<div id="editEqModal" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="editCour.php" method="POST">
					<input type="hidden" name="id" value="<?php $row['id']; ?>">

					<div class="form-group">
						<label>Nom</label>
						<input type="text" name="nom" class="form-control" required>
					</div>

					<div class="form-group">
						<label>Type</label>
						<input type="text" name="type" class="form-control" required>
					</div>

					<div class="form-group">
						<label>Quantite</label>
						<input type="number" name="quantite" class="form-control" required>
					</div>

					<div class="form-group">
						<label>Disponible</label>
						<input type="text" name="disponible" class="form-control" required>
					</div>

					<div class="form-group">
						<label>Etat</label>
						<input type="text" name="etat" class="form-control" required>
					</div>

					<input type="submit" value="Save" class="btn btn-primary">
				</form>
			</div>
		</div>
	</div>
	<!-- second table -->

	<div class="container-xl">
		<div class="table-responsive">
			<div class="table-wrapper">
				<div class="table-title">
					<div class="row">
						<div class="col-sm-6">
							<h2>Manage <b>Equipement</b></h2>
						</div>
						<div class="col-sm-6">
							<a href="#addEquipementeModal" class="btn btn-success" data-toggle="modal"><i class="material-icons">&#xE147;</i> <span>Ajouter nouveau cours</span></a>
						</div>
					</div>
				</div>
				<table class="table table-striped table-hover">
					<thead>
						<tr>

							<th>id</th>
							<th>nom</th>
							<th>type</th>
							<th>quantite</th>
							<th>disponible</th>
							<th>etat</th>
						</tr>
					</thead>
					<tbody>

						<?php
						$sql = "select * from equipement";
						$res = $conn->query($sql);

						while ($row = $res->fetch_assoc()) {
							$dis = '';
							if ($row['disponible'] == 0) {
								$dis = 'non';
							} else {
								$dis = 'oui';
							}
							echo "<tr
					<td>
							
						</td>
						<td>" . $row['id'] . "</td>
						<td>" . $row['nom'] . "</td>
						<td>" . $row['type'] . "</td>
						<td>" . $row['quantite'] . "</td>
						<td>" . $dis . "</td>
						<td>" . $row['etat'] . "</td>
						<td>

							<a href='editEqForm.php?id=" . $row['id'] . "' class='btn btn-info'><i class='material-icons' data-toggle='tooltip' title='Edit'>&#xE254;</i></a>
							<a href='deleteERow.php?id=" . $row['id'] . "' ><i class='material-icons' data-toggle='tooltip' title='Delete'>&#xE872;</i></a>
						</td>
					</tr>  ";
						}
						?>

					</tbody>
				</table>
			</div>
		</div>
	</div>
	<!-- add Modal HTML -->
	<div id="addEquipementeModal" class="modal fade">
		<div class="modal-dialog">
			<form action="addEq.php" method="POST">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title">Add Employee</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					</div>

					<div class="modal-body">
						<div class="form-group">
							<label>Nom</label>
							<input type="text" class="form-control" name="eqname" required>
						</div>

						<div class="form-group">
							<label>Type</label>
							<input type="text" class="form-control" name="type" required>
						</div>

						<div class="form-group">
							<label>Quantite</label>
							<input type="number" name="quantite" >
						</div>

						<div class="form-group">
							<label>Disponible</label>
							<input type="text" class="form-control" name="disponible" required>
						</div>

						<div class="form-group">
							<label>Etat</label>
							<input type="text" class="form-control" name="etat" required>
						</div>
					</div>

					<div class="modal-footer">
						<input type="button" class="btn btn-default" data-dismiss="modal" value="Cancel">
						<input type="submit" class="btn btn-success" value="Add">
					</div>
				</div>
			</form>
		</div>
	</div>
	</div>
	<!-- Edit Modal HTML second -->
	<div id="editEqModal" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form>
					<div class="modal-header">
						<h4 class="modal-title">Edit Employee</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label>Name</label>
							<input type="text" class="form-control" required>
						</div>
						<div class="form-group">
							<label>Email</label>
							<input type="email" class="form-control" required>
						</div>
						<div class="form-group">
							<label>Address</label>
							<textarea class="form-control" required></textarea>
						</div>
						<div class="form-group">
							<label>Phone</label>
							<input type="text" class="form-control" required>
						</div>
					</div>
					<div class="modal-footer">
						<input type="button" class="btn btn-default" data-dismiss="modal" value="Cancel">
						<input type="submit" class="btn btn-info" value="Save">
					</div>
				</form>
			</div>
		</div>
	</div>

</body>

</html>