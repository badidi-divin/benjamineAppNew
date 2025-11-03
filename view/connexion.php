<?php 
  session_start();
  require_once '../bdd/connexion.php';
  require_once '../model/authentification.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion | Paiement Personnel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="../includes/css/bootstrap.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }

    .login-container {
      background-color: #ffffff;
      padding: 40px 30px;
      border-radius: 16px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
      width: 100%;
      max-width: 450px;
    }

    .login-title {
      text-align: center;
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 25px;
      color: #2c3e50;
    }

    .form-label {
      font-weight: 600;
      color: #34495e;
    }

    .form-control {
      border-radius: 8px;
    }

    .btn-primary {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      font-weight: bold;
      background-color: #2196f3;
      border: none;
      border-radius: 30px;
      transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #1976d2;
    }

    .register-link {
      display: block;
      text-align: center;
      margin-top: 20px;
      color: #2980b9;
      text-decoration: none;
      font-weight: 500;
    }

    .register-link:hover {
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

<div class="login-container">
  <div class="login-title">
    Connexion - Gestion de Remunerations 
  </div>
  <form method="post" action="">
    <div class="mb-3">
      <label class="form-label">Nom d'utilisateur</label>
      <input type="text" name="nom" placeholder="xxxxx-xxxxxx" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Mot de passe</label>
      <input type="password" name="password" placeholder="xxxxxx-xxxxxxxx" class="form-control" required>
    </div>
    <br>
    <div class="mb-3">
      <button type="submit" class="btn btn-primary" name="formconnect">Se connecter</button>
      <a href="inscription.php" class="register-link">Créer un compte ?</a>
    </div>
  </form>
  <?php if (isset($erreur)): ?>
    <div class="error-message"><?= $erreur ?></div>
  <?php endif; ?>
</div>

</body>
</html>
