<?php
include 'config.php';

// Get faculty from GET or default to all
$faculty = isset($_GET['faculty']) ? $_GET['faculty'] : '';

if ($faculty) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE faculty = ? ORDER BY name");
    $stmt->bind_param("s", $faculty);
} else {
    $stmt = $conn->prepare("SELECT * FROM students ORDER BY faculty, name");
}

$stmt->execute();
$result = $stmt->get_result();

// Get faculties for filter
$faculties = $conn->query("SELECT DISTINCT faculty FROM students");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Étudiants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Liste des Étudiants<?php if ($faculty) echo " - $faculty"; ?></h2>
        
        <form method="get" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <select name="faculty" class="form-control">
                        <option value="">Toutes les Facultés</option>
                        <?php while($row = $faculties->fetch_assoc()): ?>
                            <option value="<?php echo $row['faculty']; ?>" <?php if ($faculty == $row['faculty']) echo 'selected'; ?>><?php echo $row['faculty']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Filtrer</button>
                </div>
            </div>
        </form>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Faculté</th>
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
                        <td><?php echo ucfirst($row['status']); ?></td>
                        <td>
                            <a href="receipt.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">Reçu</a>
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
$stmt->close();
$conn->close();
?>