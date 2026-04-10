<?php

session_start();

$error = null;
$success = null;

// Vérification que le formulaire a bien été soumis en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Nettoyage et récupération des données
    $username = trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING));
    $email    = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $password = trim($_POST['password']);

    // Vérification que tous les champs sont remplis
    if (empty($username) || empty($email) || empty($password)) {
        $error = "Tous les champs sont obligatoires.";
    } else {
        // Connexion à la base de données MySQL
        try {
            $servername = "localhost";
            $username_bdd = "ajnwmvnl_umabra-games_reset_password";
            $password_bdd = "Boub@s2008";
            $dbname = "ajnwmvnl_umabra-games_reset_password";

            $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username_bdd, $password_bdd);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Hachage du mot de passe pour la sécurité
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Préparation de la requête d'insertion en utilisant une requête préparée
            $stmt = $db->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->execute();

            // Message de succès (ou redirection)
            $success = "Inscription réussie ! Vous pouvez\ndésormais vous connecter .";

        } catch (PDOException $e) {
            // Gestion d'erreur (ex: doublon)
            if ($e->getCode() == 23000) {
                $error = "Ce nom d'utilisateur ou\ncet email existe déjà.";
            } else {
                $error = "Erreur : " . $e->getMessage();
            }
        }
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'GET' && basename($_SERVER['PHP_SELF']) === 'register.php') {
    // Affichage du formulaire, rien à faire ici
} else {
    // Si le script est accédé directement, on redirige vers le formulaire
    header("Location: register.php");
    exit();
}
?>

<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="style.css">

  <title>Log Page</title>

  <link rel="icon" href="../assets/img/logo.png" type="image/png">
  <style>
    .square {
      position: relative;
      width: 750px; /* Adjusted width */
      height: 750px; /* Adjusted height */
      display: flex;
      justify-content: center;
      align-items: center;
      margin: auto;
    }
    .success,
    .error {
      margin-top: 10px;
      margin-bottom: 10px;
      padding: 10px;
      border-radius: 5px;
      text-align: center;
      color: #fff;
      font-weight: bold;
      width: 80%; /* Adjusted width for better responsiveness */
      text-align: center;
      justify-content: center;
      display: flex;
    }

    .success {
      background-color: #4CAF50; /* Vert */
    }

    .error {
      background-color: #f44336; /* Rouge */
    }
    </style>

</head>

<body>

  <div class="square">

    <i style="--clr:#063B4E;"></i>

    <i style="--clr:#0AE669;"></i>

    <i style="--clr:#199C8C;"></i>

    <div class="log">

      <?php if (isset($error)) { echo '<p class="error">' . nl2br(htmlspecialchars($error)) . '</p>'; } ?>
      <?php if (isset($success)) { echo '<p class="success">' . nl2br(htmlspecialchars($success)) . '</p>'; } ?>

      <h2>Register</h2>

      <form action="register.php" method="post">

        <div class="inputBx">

          <input type="text" name="username" placeholder="Nom d'utilisateur" required>

        <br><br>

        </div> 

        <div class="inputBx">

          <input type="email" name="email" placeholder="Adresse email" required>

        <br><br>

        </div>

        <div class="inputBx">

          <input type="password" name="password" placeholder="Mot de passe" required>

        <br><br>

        </div> 

        <div class="inputBx">

          <input type="submit" style="font-weight: bold;" value="S'inscrire">

        <br><br>

        </div>

    </form>

    <div class="links">

      <p>Déja un compte ?</p>

      <a href="login.php">Se connecter</a>

    </div>

  </div>

</body>

</html>

