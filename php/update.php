<?php
include 'config.php';

if (isset($_POST['id']) && isset($_POST['title'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];

    // Vérifie si une nouvelle photo est envoyée
    if (isset($_FILES['photo'])) {
        // Récupère l'ancien fichier
        $stmt = $conn->prepare("SELECT filename FROM photos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($oldFilename);
        $stmt->fetch();
        $stmt->close();

        unlink("../uploads/" . $oldFilename); // Supprime l'ancienne image

        $filename = basename($_FILES['photo']['name']);
        $temp = $_FILES['photo']['tmp_name'];
        $target = "../uploads/" . $filename;

        move_uploaded_file($temp, $target);

        $stmt = $conn->prepare("UPDATE photos SET title = ?, filename = ? WHERE id = ?");
        $stmt->bind_param("ssi", $title, $filename, $id);
    } else {
        $stmt = $conn->prepare("UPDATE photos SET title = ? WHERE id = ?");
        $stmt->bind_param("si", $title, $id);
    }

    $stmt->execute();
    echo "Photo modifiée.";
}
?>
