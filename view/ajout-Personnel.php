<?php
	session_start();
	require_once '../bdd/connexion.php';
	require_once '../model/ajout-personnel.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste du Personnel - DTC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            height: 100vh;
            background-color: #002147; /* Bleu foncé */
            padding: 20px;
        }

        .sidebar .nav-link {
            color: white;
            margin: 10px 0;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background-color: #c8102e; /* Rouge DTC */
            border-radius: 10px;
        }

        .sidebar .bi {
            margin-right: 8px;
        }

        .content {
            margin-left: 250px;
            padding: 30px;
        }

        .header-title {
            font-size: 1.8rem;
            font-weight: bold;
            color: #002147;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .card-header {
            background-color: #c8102e;
            color: white;
            font-weight: bold;
            border-radius: 12px 12px 0 0;
        }

        .table th {
            background-color: #e9ecef;
        }

        .btn-icon i {
            margin-right: 5px;
        }

        .logout-btn {
            position: absolute;
            bottom: 20px;
            left: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .content {
                margin: 0;
            }
        }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <?php
        include 'menu.php';
    ?>

<div class="container-fluid col-xd-12 col-md-6 col-md-offset-3">
    <div class="card">
        <div class="card-header">
            Ajout du Personnel
        </div>
        <div class="card-body">
            <form method="post" action="" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Matricule</label>
                    <input type="text" name="matricule" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Post-nom</label>
                    <input type="text" name="postnom" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Sexe</label>
                    <select name="sexe" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        <option value="M">Masculin</option>
                        <option value="F">Féminin</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Téléphone</label>
                    <input type="tel" name="tel" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Adresse complète</label>
                    <input type="text" name="adresse" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Année d'embauche</label>
                    <input type="number" name="date_embauche" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Fonction</label>
                    <input type="text" name="type_contrat" class="form-control" required>
                </div>
				<div class="mb-3">
                    <label class="form-label">Salaire de Base($)</label>
                    <input type="number" value="xxxx-xxxx" name="salbase" class="form-control" required>
                </div>
				<div class="mb-3">
                    <label class="form-label">Transport($)</label>
                    <input type="number" value="xxxx-xxxx" name="transport" class="form-control" required>
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary" name="formconnect">
                        <i class="bi bi-save"></i> Enregistrer
                    </button>
                </div>
                <?php if (isset($erreur)): ?>
                    <div class="form-error"><?= $erreur ?></div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

</body>
</html>
