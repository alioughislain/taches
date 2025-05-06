<?php
include 'DB.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Tâche supprimée avec succès.";
    } else {
        echo "Erreur lors de la suppression de la tâche.";
    }

    $stmt->close();
    $conn->close();

    header("Location: index.php");
    exit();
} else {
    echo "ID de tâche non fourni.";
}
?>
