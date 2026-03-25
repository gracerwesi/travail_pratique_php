<?php
include 'config.php';

// Handle status update
if (isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE students SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $stmt->close();
}

// Get all students
$result = $conn->query("SELECT * FROM students ORDER BY registration_date DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification des Dossiers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Vérification des Dossiers</h2>
        
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Faculté</th>
                    <th>Document</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['faculty']; ?></td>
                        <td><a href="<?php echo $row['document_path']; ?>" target="_blank">Voir</a></td>
                        <td><?php echo ucfirst($row['status']); ?></td>
                        <td>
                            <form method="post" style="display: inline;">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <select name="status" class="form-control form-control-sm" style="display: inline; width: auto;">
                                    <option value="pending" <?php if ($row['status'] == 'pending') echo 'selected'; ?>>En attente</option>
                                    <option value="verified" <?php if ($row['status'] == 'verified') echo 'selected'; ?>>Vérifié</option>
                                    <option value="rejected" <?php if ($row['status'] == 'rejected') echo 'selected'; ?>>Rejeté</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-sm btn-primary">Mettre à jour</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <a href="index.php" class="btn btn-secondary">Retour au Menu</a>
    </div>
</body>
</html>
<?php
$conn->close();
?>