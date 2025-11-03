<?php 
session_start(); 
include '../bdd/connexion.php'; 
include '../model/selection_personnel.php'; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Salaire - DTC</title>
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
    <!-- Sidebar -->
    <?php
        include 'menu.php';
    ?>
<!-- Contenu principal -->
<div class="main-content">
    <div class="container-fluid">
        <h3 class="mb-4 text-primary fw-bold">Liste du Personnel</h3>

        <!-- Zone de recherche -->
        <div class="card mb-4">
            <div class="card-header">Recherche & Actions</div>
            <div class="card-body">
                <form method="get" class="row g-2 align-items-end">
                    <div class="col-sm-4">
                        <input type="text" name="mot1" class="form-control" placeholder="Matricule..." value="<?= htmlspecialchars($mot1 ?? '') ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-success btn-icon">
                            <i class="bi bi-search"></i> Rechercher
                        </button>
                    </div>
                    <div class="col-auto">
                        <a href="ajout-Personnel.php" class="btn btn-primary btn-icon">
                            <i class="bi bi-plus-circle"></i> Ajouter
                        </a>
                    </div>
                    <div class="col-auto">
                        <a href="imprimer.php" class="btn btn-danger btn-icon">
                            <i class="bi bi-printer"></i> Imprimer
                        </a>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-outline-success btn-icon" name="export4">
                            <i class="bi bi-file-earmark-excel"></i> Export Excel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tableau -->
        <div class="card">
            <div class="card-header">Tableau des personnels</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Matricule</th>
                            <th>Nom Complet</th>
                            <th>Sexe</th>
                            <th>Téléphone</th>
                            <th>Adresse</th>
                            <th>Date Embauche</th>
                            <th>Fonction</th>
                            <th>Salaire Base ($)</th>
                            <th>Indemnité Transport ($)</th>
                            <th>Date</th>
                            <th class="text-center" colspan="2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($et = $resultat->fetch()) { ?>
                            <tr>
                                <td><?= htmlspecialchars($et['matricule']) ?></td>
                                <td><?= htmlspecialchars($et['nom'] . ' ' . $et['postnom'] . ' ' . $et['prenom']) ?></td>
                                <td><?= htmlspecialchars($et['sexe']) ?></td>
                                <td><?= htmlspecialchars($et['tel']) ?></td>
                                <td><?= htmlspecialchars($et['adresse']) ?></td>
                                <td><?= htmlspecialchars($et['date_embauche']) ?></td>
                                <td><?= htmlspecialchars($et['type_contrat']) ?></td>
                                <td><?= htmlspecialchars($et['salbase']) ?></td>
                                <td><?= htmlspecialchars($et['transport']) ?></td>
                                <td><?= htmlspecialchars($et['date']) ?></td>
                                <td class="text-center">
                                    <a href="editer-personnel.php?id=<?= urlencode($et['matricule']) ?>" class="btn btn-warning btn-sm btn-icon">
                                        <i class="bi bi-pencil-square"></i> Editer
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a onclick="return confirm('Confirmer la suppression ?');" href="../model/supprimer-personnel.php?id=<?= urlencode($et['matricule']) ?>" class="btn btn-danger btn-sm btn-icon">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if ($resultat->rowCount() === 0): ?>
                            <tr>
                                <td colspan="12" class="text-center text-muted">Aucun personnel trouvé.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>

