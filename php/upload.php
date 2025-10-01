<?php
header('Content-Type: application/json');

include 'config.php';

if (isset($_FILES['photo']) && isset($_POST['title'])) {
    $title = $_POST['title'];
    $filename = basename($_FILES['photo']['name']);
    $temp = $_FILES['photo']['tmp_name'];
$target = __DIR__ . "/../uploads/" . $filename; // côté serveur

    if (move_uploaded_file($temp, $target)) {
        $sql = "INSERT INTO photos (title, filename) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $title, $filename);
        $stmt->execute();

        echo json_encode(["status" => "success", "message" => "Photo ajoutée."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Erreur upload."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Paramètres manquants."]);
}
?>
