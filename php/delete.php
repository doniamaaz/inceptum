<?php
header("Content-Type: application/json");
include 'config.php';

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Récupérer le nom du fichier
    $stmt = $conn->prepare("SELECT filename FROM photos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($filename);
    $stmt->fetch();
    $stmt->close();

    if ($filename) {
        // Supprimer le fichier physique s’il existe
        $filePath = "../uploads/" . $filename;
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Supprimer l’entrée en DB
        $stmt = $conn->prepare("DELETE FROM photos WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Photo supprimée avec succès"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Erreur lors de la suppression"]);
        }
        $stmt->close();
    } else {
        echo json_encode(["status" => "error", "message" => "Photo introuvable"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ID manquant"]);
}
?>
