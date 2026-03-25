<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $student = $result->fetch_assoc();
    } else {
        echo "Étudiant non trouvé.";
        exit();
    }
    $stmt->close();
} else {
    echo "ID non fourni.";
    exit();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reçu d'Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .receipt { border: 2px solid #000; padding: 20px; margin: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="receipt">
            <h2 class="text-center">Reçu d'Inscription ISESOD</h2>
            <p><strong>Numéro d'Inscription:</strong> <?php echo $student['id']; ?></p>
            <p><strong>Nom:</strong> <?php echo $student['name']; ?></p>
            <p><strong>Email:</strong> <?php echo $student['email']; ?></p>
            <p><strong>Téléphone:</strong> <?php echo $student['phone']; ?></p>
            <p><strong>Faculté:</strong> <?php echo $student['faculty']; ?></p>
            <p><strong>Adresse:</strong> <?php echo $student['address']; ?></p>
            <p><strong>Statut:</strong> <?php echo ucfirst($student['status']); ?></p>
            <p><strong>Date d'Inscription:</strong> <?php echo $student['registration_date']; ?></p>
            <p><strong>Document:</strong> <a href="<?php echo $student['document_path']; ?>" target="_blank">Voir le document</a></p>
        </div>
        <div class="text-center">
            <button onclick="window.print()" class="btn btn-primary">Imprimer</button>
            <a href="index.php" class="btn btn-secondary">Retour au Menu</a>
        </div>
    </div>
</body>
</html>