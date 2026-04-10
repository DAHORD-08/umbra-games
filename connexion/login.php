<?php

session_start();



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING));

    $password = trim($_POST['password']);



    if (empty($username) || empty($password)) {

        $error = "Tous les champs sont obligatoires.";

    } else {

        try {

            // Configuration de la base de données MySQL

            $servername = "localhost"; // ex: localhost ou un nom d'hôte spécifique

            $username_bdd = "ajnwmvnl_umabra-games_reset_password";

            $password_bdd = "Boub@s2008";

            $dbname = "ajnwmvnl_umabra-games_reset_password";



            $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username_bdd, $password_bdd);

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);



            $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");

            $stmt->bindParam(':username', $username);

            $stmt->execute();

            $user = $stmt->fetch(PDO::FETCH_ASSOC);



            if ($user && password_verify($password, $user['password'])) {

                $success = "Authentification réussie !\nRedirection...";

                $_SESSION['user'] = $user['username'];

                header("Location: dashboard.php");

                exit();

            } else {

                $error = "Nom d'utilisateur ou\nmot de passe incorrect.";

            }

        } catch (PDOException $e) {

            $error = "Erreur : " . $e->getMessage();

        }

    }

}

?>



<!DOCTYPE html>

<html lang="fr">

<head>

  <meta charset="UTF-8">

  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="style.css">

  <title>Login</title>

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

      <h2>Login</h2>

      <form action="login.php" method="post">

        <div class="inputBx">

          <input type="text" name="username" placeholder="Nom d'utilisateur" required>

        <br><br>

        </div>

        <div class="inputBx">

          <input type="password" name="password" placeholder="Mot de passe" required>

        <br><br>

        </div>

        <div class="inputBx">

          <input type="submit" style="font-weight: bold;" value="Se connecter">

        <br>

        </div>

      </form>

      <a href="forgot_password.php">Mot de passe oublié ?</a>
        <br>
      <div class="links">
        <p>Pas encore de compte ? </p> <a href="register.php">S'inscrire</a>

      </div>

    </div>

  </div>

</body>

</html>