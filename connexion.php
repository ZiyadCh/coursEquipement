<?php
$conn = new mysqli("localhost", "ziadphp", "Z3r0_123!", "fit");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
// $cq = "select * from cours ";
// $eq = "select * from equipement ";
// $cdata = $conn->query(cq);
// $eqdata = $conn->query(eq);
// $cours=[];
// $equipement =[];
// while ($cd = $cdata->fetch_assoc()) {
//     array_push($cours,$cd);
// }

// while ($ed = $eqdata->fetch_assoc()) {
//     array_push($equipement,$ed);
// }
// echo $cours;
// echo $equipement;