<?php
$host = "localhost";
$user = "root";
$password = ""; // vide par défaut dans XAMPP
$dbname = "photo_db";

// Créer connexion
$conn = new mysqli($host, $user, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Échec de connexion : " . $conn->connect_error);
}
