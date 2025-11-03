<?php
session_start();
require_once '../bdd/connexion.php';

if (!isset($_SESSION['nom'])) {
    header('location:../index.php');
    exit();
}

$totalPersonnel = $pdo->query("SELECT COUNT(*) FROM personnels")->fetchColumn();
$totalPayes = $pdo->query("SELECT COUNT(*) FROM salaire WHERE statut = 'payé'")->fetchColumn();
$presenceJour = $pdo->query("SELECT COUNT(*) FROM presence")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - Gestion du Personnel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            height: 100vh;
            background-color: #003366;
            padding-top: 20px;
            width: 250px;
        }

        .sidebar .nav-link {
            color: #ffffff;
            margin: 10px 0;
            transition: background 0.3s ease;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background-color: #0059b3;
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
            font-size: 2rem;
            font-weight: bold;
            color: #003366;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: none;
            transition: transform 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-body i {
            display: block;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .card h3 {
            font-size: 2rem;
            margin: 0;
        }

        .card p {
            margin: 0;
            font-size: 1rem;
            color: #6c757d;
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
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Barre latérale -->
   <?php 
        include 'menu.php';
    ?>

    <!-- Contenu principal -->
    <div class="content w-100">
        <div class="container">
            <div class="dashboard-header mb-4">
                <h1 class="header-title">Bienvenue <?= htmlspecialchars($_SESSION['nom']) ?> 👋</h1>
                <p class="text-muted">Tableau de bord de gestion du personnel du <strong>Kaïros Academia</strong></p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <i class="bi bi-people-fill text-primary"></i>
                            <h3><?= $totalPersonnel ?></h3>
                            <p>Total du personnel inscrit</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <i class="bi bi-cash-coin text-success"></i>
                            <h3><?= $totalPayes ?></h3>
                            <p>Agents déjà payés</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <i class="bi bi-check-circle-fill text-info"></i>
                            <h3><?= $presenceJour ?></h3>
                            <p>Présents aujourd'hui</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>
