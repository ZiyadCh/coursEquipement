<?php
$conn = new mysqli("localhost", "ziadphp", "Z3r0_123!", "fit");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}