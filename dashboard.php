<?php
session_start();

if (!isset($_SESSION["username"]) || !isset($_SESSION["id_user"])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION["username"];
$id_user = $_SESSION["id_user"];

// Connexion à la base
$conn = new mysqli("localhost", "root", "", "sport_db");
if ($conn->connect_error) {
    die("Erreur DB : " . $conn->connect_error);
}

// Récupérer les préférences de l'utilisateur connecté
$sql = "SELECT workout_type FROM preferences WHERE id_user = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();

$types = [];
while ($row = $result->fetch_assoc()) {
    $types[] = $row["workout_type"];
}

$conn->close();
?>
