<?php



$token = trim(filter_input(INPUT_GET, 'token', FILTER_SANITIZE_STRING));

$error = '';

$success = '';



if (empty($token)) {

    die("Jeton de réinitialisation manquant ou invalide.");

}



try {

    // Configuration de la base de données MySQL

    $servername = "localhost"; // ex: localhost ou un nom d'hôte spécifique

    $username = "ajnwmvnl_umabra-games_reset_password";

    $password = "Boub@s2008";

    $dbname = "ajnwmvnl_umabra-games_reset_password";



    $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);



    $stmt = $db->prepare("SELECT user_id FROM password_resets WHERE token = :token AND expires_at > CURRENT_TIMESTAMP");

    $stmt->bindParam(':token', $token);

    $stmt->execute();

    $reset = $stmt->fetch(PDO::FETCH_ASSOC);



    if (!$reset) {

        die("Jeton de réinitialisation invalide ou expiré.");

    }



    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $new_password = trim($_POST['password']);

        

        if (empty($new_password)) {

            $error = "Le mot de passe ne peut pas être vide.";

        } else {

            // 2. On hache le nouveau mot de passe.

            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);

            

            // 3. On met à jour le mot de passe de l'utilisateur.

            $stmt = $db->prepare("UPDATE users SET password = :password WHERE id = :id");

            $stmt->bindParam(':password', $hashedPassword);

            $stmt->bindParam(':id', $reset['user_id']);

            $stmt->execute();

            

            // 4. On supprime le jeton utilisé.

            $stmt = $db->prepare("DELETE FROM password_resets WHERE token = :token");

            $stmt->bindParam(':token', $token);

            $stmt->execute();

            

            // 5. Redirection vers la page de connexion avec un message de succès.

            header("Location: login.html?success=password_reset");

            exit();

        }

    }



} catch (PDOException $e) {

    $error = "Erreur : " . $e->getMessage();

}



?>

<!DOCTYPE html>

<html lang="fr">

<head>

  <meta charset="UTF-8">

  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="style.css">

  <title>Réinitialiser le mot de passe</title>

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

      <h2>Réinitialiser le mot de passe</h2>

      <form action="reset_password.php?token=<?php echo htmlspecialchars($token); ?>" method="post">

        <div class="inputBx">

          <input type="password" name="password" placeholder="Nouveau mot de passe" required>

        <br><br>

        </div>

        <div class="inputBx">

          <input type="submit" style="font-weight: bold;" value="Mettre à jour le mot de passe">

        </div>

      </form>

      <div class="links">

        <p>Retour à la page de <a href="login.php">connexion</a></p>

      </div>

    </div>

  </div>
</body>
</html>