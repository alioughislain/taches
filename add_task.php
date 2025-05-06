<?php
include 'DB.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];

    if (!empty($title)) {
        $stmt = $conn->prepare("INSERT INTO tasks (title) VALUES (?)");
        $stmt->bind_param("s", $title);

        if ($stmt->execute()) {
            echo "Tâche ajoutée avec succès.";
        } else {
            echo "Erreur lors de l'ajout de la tâche.";
        }

        $stmt->close();
    } else {
        echo "Le champ de la tâche est vide.";
    }

    $conn->close();
    header("Location: index.php");
    exit();
}
?>
