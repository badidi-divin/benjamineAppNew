<?php 
session_start();
require_once '../bdd/connexion.php';
require_once '../model/edit-personnel.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Édition Enseignant</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 60px;
        }

        .form-container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
        }

        .form-title {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
            color: #343a40;
        }

        .btn-submit {
            width: 100%;
        }

        .error-message {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <div class="form-container">
        <h3 class="form-title">ÉDITION ENSEIGNANT</h3>

        <form method="post" action="" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control" required value="<?= htmlspecialchars($userinfo['nom']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Post-nom</label>
                <input type="text" name="postnom" class="form-control" required value="<?= htmlspecialchars($userinfo['postnom']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Prénom</label>
                <input type="text" name="prenom" class="form-control" required value="<?= htmlspecialchars($userinfo['prenom']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Sexe</label>
                <select name="sexe" class="form-select" required>
                    <option value="M" <?= $userinfo['sexe'] === 'M' ? 'selected' : '' ?>>Masculin</option>
                    <option value="F" <?= $userinfo['sexe'] === 'F' ? 'selected' : '' ?>>Féminin</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Téléphone</label>
                <input type="text" name="tel" class="form-control" required value="<?= htmlspecialchars($userinfo['tel']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Adresse complète</label>
                <input type="text" name="adresse" class="form-control" required value="<?= htmlspecialchars($userinfo['adresse']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Année d'embauche</label>
                <input type="number" name="date_embauche" class="form-control" required value="<?= htmlspecialchars($userinfo['date_embauche']) ?>">
            </div>

            <div class="mb-4">
                <label class="form-label">Fonction</label>
                <input type="text" name="type_contrat" class="form-control" required value="<?= htmlspecialchars($userinfo['type_contrat']) ?>">
            </div>

            <button type="submit" class="btn btn-primary btn-submit" name="formconnect">Enregistrer les modifications</button>

            <?php if (isset($erreur)): ?>
                <div class="error-message"><?= htmlspecialchars($erreur) ?></div>
            <?php endif; ?>
        </form>
    </div>
</div>

</body>
</html>
