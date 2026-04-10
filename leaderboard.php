<?php
header('Content-Type: text/html; charset=utf-8');

// Connexion BDD
$host = "localhost";
$dbname = "ajnwmvnl_umabra-games_reset_password";
$dbuser = "ajnwmvnl_umabra-games_reset_password";
$dbpass = "Boub@s2008";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $dbuser, $dbpass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Connexion échouée : " . $e->getMessage());
}

// Fonction pour formater le temps en MM:SS
function formatTime($seconds) {
    if ($seconds === null) return "N/A";
    $minutes = floor($seconds / 60);
    $seconds_part = $seconds % 60;
    return str_pad($minutes, 2, '0', STR_PAD_LEFT) . ":" . str_pad($seconds_part, 2, '0', STR_PAD_LEFT);
}

// --- GESTION DU FILTRE DE JEU ---
$gameId = isset($_GET['game']) ? intval($_GET['game']) : 1; // Par défaut, afficher le classement du jeu 1
$tableName = '';
$columnName = '';
$gameTitle = '';

// Définir la colonne de la BDD et le titre en fonction du jeu sélectionné
switch ($gameId) {
    case 2:
        $columnName = 'best_time_game2';
        $gameTitle = 'CHIMERA';
        break;
    case 3:
        $columnName = 'best_time_game3';
        $gameTitle = 'PHENIX';
        break;
    case 1:
    default:
        $columnName = 'best_time_game1';
        $gameTitle = 'UMBRA';
        break;
}

// --- GESTION DE LA RECHERCHE ET DU CLASSEMENT ---
$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';
$whereClause = "WHERE $columnName IS NOT NULL";
$params = [];

if (!empty($searchQuery)) {
    $whereClause .= " AND username LIKE :search";
    $params[':search'] = "%" . $searchQuery . "%";
}

$orderByClause = "ORDER BY $columnName ASC";
$limitClause = "LIMIT 100";

// Requête SQL pour récupérer les meilleurs temps du jeu sélectionné
$sql = "SELECT username, $columnName FROM users $whereClause $orderByClause $limitClause";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMBRA Game - Classement</title>
    <link rel="icon" href="../assets/img/logo.png" type="image/png">
    <link rel="stylesheet" href="jeu1/css/style.css">
<style>
.back-button {
    text-decoration: none;
    color: #fff;
    background-color: #333;
    padding: 10px 15px;
    border-radius: 5px;
    display: inline-block;
    margin-bottom: 20px;
    transition: background-color 0.3s, transform 0.3s;
}

.back-button:hover {
    background-color: #555;
    transform: translateY(-2px);
}
/* Styles pour les boutons de filtre */
.filter-buttons {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin-bottom: 20px;
}

.filter-buttons a {
    font-family: 'Open Sans', sans-serif;
    font-weight: 600;
    font-size: 14px;
    padding: 10px 15px;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s, color 0.3s;
}

.button-game-1 {
  background: transparent;
  color: #0AE669;
  border: 1px solid #0AE669;
}

.button-game-1:hover {
  background: #0AE669;
  color: #151f28;
}

.filter-buttons a.active.button-game-1 {
  background-color: #0AE669;
  color: #151f28;
  pointer-events: none; /* Désactive le clic sur le bouton actif */
}

.button-game-2 {
  background: transparent;
  color: #00e1ff;
  border: 1px solid #00e1ff;
}

.button-game-2:hover {
  background: #00e1ff;
  color: #151f28;
}

.filter-buttons a.active.button-game-2 {
    background-color: #00e1ff;
    color: #151f28;
    pointer-events: none; /* Désactive le clic sur le bouton actif */
}

.button-game-3 {
  background: transparent;
  color: #ffb700;
  border: 1px solid #ffb700;
}

.button-game-3:hover {
  background: #ffb700;
  color: #151f28;
}

.filter-buttons a.active.button-game-3 {
    background-color: #ffb700;
    color: #151f28;
    pointer-events: none; /* Désactive le clic sur le bouton actif */
}

/* Styles pour le tableau des scores */
.leaderboard-table {
  width: 100%;
  margin-top: 2rem;
  border-collapse: collapse;
  color: #fff;
}
.leaderboard-table th, .leaderboard-table td {
  border: 1px solid var(--medium-grey);
  padding: 0.75rem;
  text-align: left;
}
.leaderboard-table th {
  background-color: var(--dark-grey);
  color: var(--primary-color);
}
.leaderboard-table tr:nth-child(even) {
  background-color: #111;
}
.rank {
  text-align: center;
  font-weight: bold;
  color: var(--primary-color);
}
</style>
</head>
<body>
    <div class="scanlines"></div>
    <div class="container">
        <header style="text-align: center;">
            <h1>Classement des Agents</h1>
            <p>Seuls les 100 meilleurs agents sont affichés.</p>
        </header>

        <main>

        <button type="submit" class="back-button" onclick="window.location.href='index.php'" style="margin-bottom: 20px; display: flex; align-items: center; gap: 6px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
              <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
          </svg>Accueil
        </button>

         <div class="filter-buttons">
    <a href="?game=1" class="filter-button button-game-1 <?= ($gameId == 1) ? 'active' : '' ?>">UMBRA</a>
    <a href="?game=2" class="filter-button button-game-2 <?= ($gameId == 2) ? 'active' : '' ?>">CHIMERA</a>
    <a href="?game=3" class="filter-button button-game-3 <?= ($gameId == 3) ? 'active' : '' ?>">PHENIX</a>
</div>

            <form method="GET" action="leaderboard.php">
                <input type="text" name="search" placeholder="Rechercher un agent..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                <button type="submit">Rechercher</button>
            </form>

            <table class="leaderboard-table">
                <thead>
                    <tr>
                        <th class="rank">#</th>
                        <th>Agent</th>
                        <th>Meilleur Temps</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($results)): ?>
                        <tr>
                            <td colspan="3" style="text-align: center;">Aucun score à afficher.</td>
                        </tr>
                    <?php else: ?>
                        <?php
                        $rank = 1;
                        foreach ($results as $row):
                            $formattedTime = formatTime($row[$columnName]);
                        ?>
                        <tr>
                            <td class="rank"><?= $rank++ ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= $formattedTime ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>