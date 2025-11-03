<?php
  session_start();
  require_once '../bdd/connexion.php';
  require_once '../model/inscription.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription | Paiement Scolaire</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="../includes/css/bootstrap.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #667eea, #764ba2);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }

    .register-container {
      background: #ffffff;
      padding: 40px 30px;
      border-radius: 16px;
      box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 480px;
    }

    .register-title {
      text-align: center;
      font-size: 28px;
      font-weight: bold;
      color: #2c3e50;
      margin-bottom: 25px;
    }

    .form-label {
      font-weight: 600;
      color: #34495e;
    }

    .form-control {
      border-radius: 8px;
      padding: 10px;
      font-size: 15px;
    }

    .btn-primary {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      font-weight: bold;
      background-color: #5a67d8;
      border: none;
      border-radius: 30px;
      margin-top: 10px;
      transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #434190;
    }

    .login-link {
      display: block;
      text-align: center;
      margin-top: 20px;
      color: #4a5568;
      font-weight: 500;
      text-decoration: none;
    }

    .login-link:hover {
      text-decoration: underline;
    }

    .error-message {
      color: red;
      text-align: center;
      margin-top: 15px;
    }
  </style>
</head>
<body>

<div class="register-container">
  <div class="register-title">
    Création du compte
  </div>
  <form method="post" action="">
    <div class="mb-3">
      <label class="form-label">Nom d'utilisateur</label>
      <input type="text" name="nom" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Mot de passe</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary" name="formconnect">Créer un compte</button>
    <a href="connexion.php" class="login-link">Déjà un compte ? Se connecter</a>
  </form>

  <?php if (isset($erreur)): ?>
    <div class="error-message"><?= $erreur ?></div>
  <?php endif; ?>
</div>

</body>
</html>
