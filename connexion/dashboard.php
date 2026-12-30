<?php
session_start();
// Si l'utilisateur n'est pas connecté, on le renvoie vers la page de connexion.
if (!isset($_SESSION['id'], $_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Tableau de Bord - Redirection en cours...</title>
    <link rel="icon" href="../assets/img/logo.png" type="image/png">
<style>
body {
  display: flex;
  justify-content: center;
  align-items: center;
  text-align: center;
  min-height: 100vh;
  background: #151f28;
  color: #fff;
  font-size: 21px;
}
.square {
      position: relative;
      width: 750px; /* Adjusted width */
      height: 750px; /* Adjusted height */
      display: flex;
      justify-content: center;
      align-items: center;
      margin: auto;
    }
.log .links {
  position: relative;
  width: 100%;
  display: flex;
  align-items: center;
  text-align: center;
  justify-content: center;
  padding: 0 15px;
  color: #fff;
  font-size: 20px;
}
</style>
</head>
<body class="dashboard">
  <div class="square">
    <i style="--clr:#063B4E;"></i>
    <i style="--clr:#0AE669;"></i>
    <i style="--clr:#199C8C;"></i>
    <div class="log">
      <div class="auth-container">
        <h2>Bienvenue, <?php echo htmlspecialchars($_SESSION['user']); ?> !</h2>
        <br>
        <p>Authentification réussie.<br>Préparation de l'environnement de jeu...</p>
        <br>
        <p class="redirect-message">
            Vous serez redirigé vers <br> votre tableau de bord dans 
            <span id="countdown">3</span> secondes...
        </p>
    </div>
    </div>
  </div>

    <script>
        // On encapsule le code dans une fonction pour ne pas polluer l'espace global.
        (function() {
            // Le temps de départ en secondes.
            let secondsLeft = 3;

            // L'élément HTML où afficher le décompte.
            const countdownElement = document.getElementById('countdown');

            // On lance un minuteur qui s'exécute toutes les 1000 millisecondes (1 seconde).
            const timer = setInterval(function() {
                // On décrémente le compteur.
                secondsLeft--;
                
                // On met à jour le texte dans le span.
                countdownElement.textContent = secondsLeft;

                // Si le compteur atteint 0...
                if (secondsLeft <= 0) {
                    // On arrête le minuteur pour qu'il ne continue pas en boucle.
                    clearInterval(timer);
                    
                    // On redirige le navigateur vers la page de l'escape game.
                    window.location.href = 'profile.php';
                }
            }, 1000);
        })();
    </script>

</body>
</html>