<?php
session_start();
require_once '../bdd/connexion.php';
require_once '../model/ajout-salaire.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout Salaire - DTC</title>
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

        .card {
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .card-header {
            background-color: #c8102e;
            color: white;
            font-weight: bold;
            text-align: center;
            border-radius: 12px 12px 0 0;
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
        $pageActive = basename(__FILE__);
        include 'menu.php'; 
    ?>

    <!-- Contenu principal -->
    <div class="content container-fluid">
        <div class="card col-lg-12 mx-auto">
            <div class="card-header">
                CALCUL DE SALAIRE MENSUEL
            </div>
            <div class="card-body">
                <form method="post" action="" enctype="multipart/form-data">
                    <!-- Matricule -->
                    <div class="mb-3">
                        <label for="matricule" class="form-label">Matricule du personnel</label>
                        <select name="matricule" id="matricule" class="form-select" required>
                            <option selected disabled>Choisissez un agent</option>
                            <?php
                                $ps = $pdo->prepare("SELECT * FROM personnels");
                                $ps->execute();
                                while ($s = $ps->fetch(PDO::FETCH_OBJ)) {
                                    echo "<option value=\"$s->matricule\">$s->matricule - $s->nom $s->prenom - $s->nom $s->salbase USD</option>";
                                }
                            ?>
                        </select>
                    </div>

                    <!-- Absence non justifiée -->
                    <div class="mb-3">
                        <label for="absence" class="form-label">Absence Non Justifiée ($)</label>
                        <input type="number" name="absence" id="absence" class="form-control" required>
                    </div>
					  <!-- Absence non justifiée -->
					<div class="mb-3">
                        <label for="absence" class="form-label">IPR ($)</label>
                        <input type="number" name="ipr"  class="form-control" required>
                    </div>

                    <!-- Bouton Enregistrer -->
                    <div class="text-end">
                        <button type="submit" class="btn btn-danger" name="formconnect">
                            <i class="bi bi-save"></i> Enregistrer
                        </button>
                    </div>
                </form>

                <!-- Message d'erreur -->
                <?php if (isset($erreur)): ?>
                    <div class="alert alert-danger mt-3">
                        <?= htmlspecialchars($erreur) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
