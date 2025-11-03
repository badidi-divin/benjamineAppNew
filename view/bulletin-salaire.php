<?php
session_start();
$id = 1;
require_once("../bdd/connexion.php");
require_once('../model/selection_salaire-2.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bulletin de Paie</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../includes/css/bootstrap.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            margin-top: 40px;
        }
        .header-title {
            text-align: center;
            font-size: 30px;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .card-header {
            background: linear-gradient(to right, #0d6efd, #dc3545);
            color: #fff;
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
        .table td, .table th {
            padding: 12px;
            vertical-align: middle;
        }
        .label {
            font-weight: 600;
            color: #343a40;
        }
        .value {
            text-align: right;
            color: #212529;
        }
        .signature {
            margin-top: 60px;
            text-align: center;
            font-style: italic;
            color: #6c757d;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-title" align="left">KAIROS ACADEMIA</div>

    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">Bulletin de Paie</div>
                <div class="card-body">
                    <?php while ($et = $resultat->fetch()) : ?>
                        <table class="table table-bordered">
                            <tr>
                                <td><span class="label">N° :</span></td>
                                <td class="value"><?= $et['id']; ?></td>
                                <td><span class="label">Matricule :</span></td>
                                <td class="value"><?= $et['matricule']; ?></td>
                            </tr>
                            <tr>
                                <td><span class="label">Ancienneté :</span></td>
                                <td class="value"><?= $et['anciennete']; ?> ans</td>
                            </tr>
                            <tr>
                                <td><span class="label">Salaire de Base :</span></td>
                                <td class="value"><?= $et['salbase']; ?> $</td>
								<td><span class="label">Transport($) :</span></td>
                                <td class="value"><?= $et['transport']; ?> $</td>
                                <td><span class="label">IPR($) :</span></td>
                                <td class="value"><?= $et['ipr']; ?></td>
                            </tr>
                            <tr>
                                <td><span class="label">Prime :</span></td>
                                <td class="value"><?= $et['prime']; ?> $</td>
                                <td><span class="label">Salaire Net :</span></td>
                                <td class="value fw-bold text-success"><?= $et['salnet']; ?> $</td>
                            </tr>
                            <tr>
                                <td><span class="label">Mois :</span></td>
                                <td class="value"><?= $et['mois']; ?></td>
                                <td><span class="label">Année :</span></td>
                                <td class="value">20<?= $et['annee']; ?></td>
                            </tr>
                        </table>
                        <div class="signature">Signature de l’agent</div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
window.onload = function () {
    const content = document.documentElement.innerHTML;
    const printWindow = window.open('', '', 'height=800,width=900');
    printWindow.document.write('<html><head><title>Bulletin de Paie - Kairos</title>');
    printWindow.document.write('<link rel="stylesheet" href="../includes/css/bootstrap.css">');
    printWindow.document.write('<style>body{font-family:Arial;} .card{margin-top:20px;} .card-header{background: linear-gradient(to right,#0d6efd,#dc3545);color:#fff;text-align:center;font-weight:bold;font-size:22px;} .header-title{text-align:center;font-size:28px;font-weight:bold;color:#0d6efd;margin-bottom:20px;} .label{font-weight:bold;} .signature{text-align:center;font-style:italic;margin-top:40px;color:#666;}</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write(content);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
};
</script>

</body>
</html>
