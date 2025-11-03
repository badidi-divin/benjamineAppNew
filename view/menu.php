<?php
$pageActive = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar d-flex flex-column p-3 text-white position-fixed">
    <h4 class="text-white mb-4 text-center">GESTION RH</h4>
    <ul class="nav nav-pills flex-column">
        <li>
            <a href="tableau-de-bord.php" class="nav-link <?= $pageActive === 'tableau-de-bord.php' ? 'active' : '' ?>">
                <i class="bi bi-house-door"></i> Accueil
            </a>
        </li>
        <li>
            <a href="personnel.php" class="nav-link <?= $pageActive === 'personnel.php' ? 'active' : '' ?>">
                <i class="bi bi-people"></i> Personnel
            </a>
        </li>
        <li>
            <a href="salaire.php" class="nav-link <?= $pageActive === 'salaire.php' ? 'active' : '' ?>">
                <i class="bi bi-cash-stack"></i> Salaire
            </a>
        </li>
    </ul>
    <a class="nav-link" href="logout.php">
        <i class="bi bi-box-arrow-right"></i> Déconnexion (<?= htmlspecialchars($_SESSION['nom']) ?>)
    </a>
</div>
