<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISESOD - Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Système d'Inscription ISESOD</h1>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Menu Principal</h5>
                        <a href="register.php" class="btn btn-primary btn-block">S'inscrire</a><br><br>
                        <a href="list_students.php" class="btn btn-secondary btn-block">Liste des Étudiants par Faculté</a><br><br>
                        <a href="verify.php" class="btn btn-warning btn-block">Vérifier les Dossiers</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
