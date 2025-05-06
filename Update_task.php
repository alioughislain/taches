<?php
include 'DB.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("UPDATE tasks SET status = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Tâche mise à jour avec succès.";
    } else {
        echo "Erreur lors de la mise à jour de la tâche.";
    }

    $stmt->close();
    $conn->close();

    header("Location: index.php");
    exit();
} else {
    echo "ID de tâche non fourni.";
}
?>
