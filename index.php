<?php
include 'DB.php';


// Récupérer toutes les tâches depuis la base de données
$sql = "SELECT * FROM tasks ORDER BY created_at DESC"; //ORDER BY CREATED_AT DESC C'EST UNE COLONNE POUR LE TEMPS 
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Tâches</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Gestion des Tâches</h1>

    <!-- Formulaire pour ajouter une nouvelle tâche -->
    <form action="add_task.php" method="POST">
        <input type="text" name="title" placeholder="Titre de la tâche" required>
        <textarea name="description" placeholder="Description"></textarea>
        <input type="date" name="due_date">
        <button type="submit">Ajouter</button>
    
    </form>

    <h2>Liste des Tâches</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Description</th>
            <th>Date limite</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>

        <?php
        
        if ($result->num_rows > 0) {
            while ($task = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $task['id'] . "</td>";
                echo "<td>" . $task['title'] . "</td>";
                echo "<td>" . $task['description'] . "</td>";
                echo "<td>" . $task['created_at'] . "</td>";
                echo "<td>" . $task['status'] . "</td>";
                echo "<td>
            
                        <a href='update_task.php?id=" . $task['id'] . "'>Terminer</a> | 
                        <a href='delete_task.php?id=" . $task['id'] . "' onclick='return confirm(\"Supprimer cette tâche ?\")'>Supprimer</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>Aucune tâche trouvée.</td></tr>";
            $description =$_POST['description'] ?? '';
        }
        ?>
    </table>
</body>
</html>
