<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMBRA Games - Trilogie d'Escape Games Web</title>
    <meta name="description" content="Plongez dans la trilogie UMBRA Games, une série d'escape games en ligne complexes et immersifs. Testez votre logique et vos réflexes pour déjouer une conspiration numérique. Jouez dès maintenant !">
    <link rel="icon" type="image/png" href="./assets/img/logo2.png">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

    <header class="main-header">
        <nav class="main-nav">
            <a class="nav-logo" href="./">UMBRA_Archives</a>
            <a href="connexion/profile.php" class="nav-button">Compte</a>
        </nav>
    </header>

    <main>
        <section class="hero-section">
            <div class="hero-content">
                <h1 class="hero-title" data-text="La Trilogie UMBRA">La Trilogie UMBRA</h1>
                <p class="hero-subtitle">Trois menaces. Trois époques. Une seule chance de réussir. Votre légende commence ici.</p>
                <div class="cta-buttons-container">
                    <a href="#missions" class="cta-button">CHOISIR VOTRE MISSION</a>
                    <a href="#leaderboard" class="cta-button">VOIR LES CLASSEMENTS</a>
                </div>
            </div>
        </section>

        <section id="missions" class="section base-section reveal">
            <h2>// ACCÈS AUX SIMULATIONS_</h2>
            <div class="missions-grid">
                <article class="mission-card reveal">
                    <div class="mission-header game-1">
                        <h3>Opus 1 : La Boîte Noire d'UMBRA</h3>
                    </div>
                    <div class="mission-body">
                        <p>Dans ce premier escape game, infiltrez le serveur originel d'UMBRA. Une série d'énigmes laissées par un ingénieur excentrique protège une technologie capable de dérober des données à l'échelle mondiale.</p>
                        <a href="#details-game-1" class="mission-button">En Savoir Plus</a>
                    </div>
                </article>
                <article class="mission-card reveal">
                    <div class="mission-header game-2">
                        <h3>Opus 2 : L'Éveil de CHIMERA</h3>
                    </div>
                    <div class="mission-body">
                        <p>Le premier serveur n'était qu'un leurre. Dans le deuxième escape game, CHIMERA, une IA adaptative, s'est réveillée et est maintenant active. Traquez et neutralisez-la à travers ses sous-systèmes avant qu'elle ne prenne le contrôle.</p>
                        <a href="#details-game-2" class="mission-button">En Savoir Plus</a>
                    </div>
                </article>
                <article class="mission-card reveal">
                    <div class="mission-header game-3">
                        <h3>Opus 3 : Le Protocole PHENIX</h3>
                    </div>
                    <div class="mission-body">
                        <p>La défaite de CHIMERA a enclenché un protocole de la dernière chance, le protocole PHENIX. Dans le troisième escape game, faites des puzzles et retrouvez les fragments de son code sur des archives oubliées et purgez-les définitivement.</p>
                        <a href="#details-game-3" class="mission-button">En Savoir Plus</a>
                    </div>
                </article>
            </div>
        </section>

        <section id="details-game-1" class="section details-section reveal">
            <h2 class="details-head-game-1">// Opus 1 : La Boîte Noire d'UMBRA</h2>
            <br>
            <p class="details-intro">Cette mission inaugurale teste vos compétences fondamentales d'agent. Vous ferez face à des puzzles classiques de sécurité informatique dans un environnement sous haute tension.</p>
            <div class="feature-list">
                <div class="feature-item"><span>🧠</span><h3>Logique & Énigmes</h3><p>Déchiffrez des messages et résolvez des énigmes textuelles pour trouver des mots de passe.</p></div>
                <div class="feature-item"><span>👁️</span><h3>Observation et Fouille</h3><p>Le moindre détail compte. Apprenez à regarder au-delà de l'évidence, y compris dans le code source.</p></div>
                <div class="feature-item"><span>🔢</span><h3>Codes & Chiffres</h3><p>Convertissez des données binaires et manipulez des terminaux pour déverrouiller les systèmes.</p></div>
            </div>
            <a href="jeu1/portail.html?newgame=true" class="cta-button button-game-1">Lancer la Mission UMBRA</a>
        </section>

        <section id="details-game-2" class="section details-section reveal">
            <h2 class="details-head-game-2">// Opus 2 : L'Éveil de CHIMERA</h2>
            <br>
            <p class="details-intro">L'IA CHIMERA est une menace active et dynamique. Cette mission teste votre capacité à réagir en temps réel face à des systèmes qui se défendent activement.</p>
            <div class="feature-list">
                <div class="feature-item"><span>⚡</span><h3>Réflexes & Timing</h3><p>Capturez des paquets de données valides dans un flux à haute vitesse avant qu'il ne soit trop tard.</p></div>
                <div class="feature-item"><span>🤔</span><h3>Déduction Pure</h3><p>Faites face à un noyau chiffré et déduisez la combinaison correcte avec des indices limités à chaque tentative.</p></div>
                <div class="feature-item"><span>🎶</span><h3>Mémoire Audio-Visuelle</h3><p>Synchronisez-vous avec le cœur de l'IA en reproduisant des séquences de sons et de couleurs de plus en plus complexes.</p></div>
            </div>
            <a href="#" class="cta-button button-game-2">Mission à venir</a>
        </section>

        <section id="details-game-3" class="section details-section reveal">
            <h2 class="details-head-game-3">// Opus 3 : Le Protocole PHENIX</h2>
            <br>
            <p class="details-intro">Le système est en ruines mais toujours dangereux. Naviguez dans des archives corrompues et manipulez des données endommagées pour empêcher la renaissance d'UMBRA.</p>
            <div class="feature-list">
                <div class="feature-item"><span>📂</span><h3>Analyse Forensique</h3><p>Explorez des systèmes de fichiers délabrés et analysez des données audio-visuelles pour y trouver des indices.</p></div>
                <div class="feature-item"><span>🔧</span><h3>Manipulation de Données</h3><p>Restaurez des images corrompues pixel par pixel et interagissez avec des interfaces de bas niveau.</p></div>
                <div class="feature-item"><span>⌨️</span><h3>Systèmes Rétro</h3><p>Prenez le contrôle d'une interface BIOS pour lancer la commande de purge finale et terminer votre mission.</p></div>
            </div>
            <a href="#" class="cta-button button-game-3">Mission à venir</a>
        </section>

        <section id="leaderboard" class="section leaderboard-section reveal">
            <h2>// ACCÈS AUX CLASSEMENTS_</h2>
            
            <?php
            // --- CONNEXION À LA BASE DE DONNÉES ---
            // Les mêmes détails de connexion que dans vos autres fichiers
            $host = "localhost";
            $dbname = "ajnwmvnl_umabra-games_reset_password";
            $dbuser = "ajnwmvnl_umabra-games_reset_password";
            $dbpass = "Boub@s2008";
            $pdo = null;

            try {
                $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $dbuser, $dbpass);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (Exception $e) {
                // En cas d'erreur de connexion, affiche un message discret et continue
                echo "<p style='text-align: center; color: #ff0000; padding: 20px 0;'>Erreur de connexion à la base de données. Les classements ne sont pas disponibles.</p>";
            }

            // --- DÉFINITION DE LA FONCTION DE FORMATAGE (PLACÉE ICI POUR ÊTRE TOUJOURS DISPONIBLE) ---
            function formatTime($seconds) {
                if ($seconds === null) return "N/A";
                $minutes = floor($seconds / 60);
                $seconds_part = $seconds % 60;
                return str_pad($minutes, 2, '0', STR_PAD_LEFT) . ":" . str_pad($seconds_part, 2, '0', STR_PAD_LEFT);
            }
            ?>
            
            <div class="missions-grid">
                <article class="mission-card reveal">
                    <div class="mission-header game-1">
                        <h3>Opus 1 : Classement des Agents sur UMBRA</h3>
                    </div>
                    <div class="mission-body">
                        <?php
                        if ($pdo) {
                            try {
                                $stmt = $pdo->query("
                                    SELECT username, best_time_game1
                                    FROM users
                                    WHERE best_time_game1 IS NOT NULL
                                    ORDER BY best_time_game1 ASC
                                    LIMIT 3
                                ");
                                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                if (empty($results)) {
                                    echo "<p style='text-align: center;'>Aucun score n'a encore été enregistré.</p>";
                                } else {
                                    echo "<p style='text-align: center; margin-bottom: 15px;'><strong>Top 3 des meilleurs temps :</strong></p>";
                                    echo "<ol style='padding-left: 20px; text-align: left;'>";
                                    foreach ($results as $row) {
                                        echo "<li><strong>" . htmlspecialchars($row['username']) . "</strong> - " . formatTime($row['best_time_game1']) . "</li>";
                                    }
                                    echo "</ol>";
                                }
                            } catch (Exception $e) {
                                echo "<p style='text-align: center; color: #ff0000;'>Erreur lors de la récupération des scores.</p>";
                            }
                        }
                        ?>
                        <a href="leaderboard.php?game=1" class="mission-button">Voir le Classement Complet</a>
                    </div>
                </article>
                
                <article class="mission-card reveal">
                    <div class="mission-header game-2">
                        <h3>Opus 2 : Classement des Agents sur CHIMERA</h3>
                    </div>
                    <div class="mission-body">
                        <?php
                        if ($pdo) {
                            try {
                                $stmt = $pdo->query("
                                    SELECT username, best_time_game2
                                    FROM users
                                    WHERE best_time_game2 IS NOT NULL
                                    ORDER BY best_time_game2 ASC
                                    LIMIT 3
                                ");
                                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                if (empty($results)) {
                                    echo "<p style='text-align: center;'>Aucun score n'a encore été enregistré.</p>";
                                } else {
                                    echo "<p style='text-align: center; margin-bottom: 15px;'><strong>Top 3 des meilleurs temps :</strong></p>";
                                    echo "<ol style='padding-left: 20px; text-align: left;'>";
                                    foreach ($results as $row) {
                                        echo "<li><strong>" . htmlspecialchars($row['username']) . "</strong> - " . formatTime($row['best_time_game2']) . "</li>";
                                    }
                                    echo "</ol>";
                                }
                            } catch (Exception $e) {
                                echo "<p style='text-align: center; color: #ff0000;'>Erreur lors de la récupération des scores.</p>";
                            }
                        }
                        ?>
                        <a href="leaderboard.php?game=2" class="mission-button">Voir le Classement Complet</a>
                    </div>
                </article>
                
                <article class="mission-card reveal">
                    <div class="mission-header game-3">
                        <h3>Opus 3 : Classement des Agents sur PHENIX</h3>
                    </div>
                    <div class="mission-body">
                        <?php
                        if ($pdo) {
                            try {
                                $stmt = $pdo->query("
                                    SELECT username, best_time_game3
                                    FROM users
                                    WHERE best_time_game3 IS NOT NULL
                                    ORDER BY best_time_game3 ASC
                                    LIMIT 3
                                ");
                                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                if (empty($results)) {
                                    echo "<p style='text-align: center;'>Aucun score n'a encore été enregistré.</p>";
                                } else {
                                    echo "<p style='text-align: center; margin-bottom: 15px;'><strong>Top 3 des meilleurs temps :</strong></p>";
                                    echo "<ol style='padding-left: 20px; text-align: left;'>";
                                    foreach ($results as $row) {
                                        echo "<li><strong>" . htmlspecialchars($row['username']) . "</strong> - " . formatTime($row['best_time_game3']) . "</li>";
                                    }
                                    echo "</ol>";
                                }
                            } catch (Exception $e) {
                                echo "<p style='text-align: center; color: #ff0000;'>Erreur lors de la récupération des scores.</p>";
                            }
                        }
                        ?>
                        <a href="leaderboard.php?game=3" class="mission-button">Voir le Classement Complet</a>
                    </div>
                </article>
            </div>
        </section>

        <section id="credits" class="section base-section reveal">
            <h2>// END OF LINE_</h2>
            <div class="credits-container">
                <div class="credit-card">
                    <h3>CONCEPT & DIRECTION CRÉATIVE</h3>
                    <p>LE HIR Killian, alias DAHORD</p>
                    <span>Un concept est le squelette d'une idée. La création est la vie que l'on y donne.</span>
                    <span> La perfection est atteinte, non pas lorsqu'il n'y a plus rien à ajouter, mais lorsqu'il n'y a plus rien à enlever.</span>
                </div>
                <div class="credit-card">
                    <h3>ARCHITECTURE & DÉVELOPPEMENT</h3>
                    <p>LE HIR Killian, alias DAHORD</p>
                    <span>Un bon développeur ne se contente pas de coder la solution, il conçoit l'architecture qui la rendra solide et durable.</span>
                    <span> Tout comme il ne mémorise pas le code, il maîtrise l'art de la recherche...</span>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="social-links">
            <a href="https://www.youtube.com/@dahordklh" aria-label="YouTube" class="social-link">
                <i class="fab fa-youtube"></i>
                <span class="tooltip">YouTube</span>
            </a>
            <a href="https://www.twitch.tv/dahord_08" aria-label="Twitch" class="social-link">
                <i class="fab fa-twitch"></i>
                <span class="tooltip">Twitch</span>
            </a>
            <a href="https://github.com/DAHORD-08" aria-label="GitHub" class="social-link">
                <i class="fab fa-github"></i>
                <span class="tooltip">GitHub</span>
            </a>
            <a href="https://www.snapchat.com/add/killian.lh08" aria-label="Snapchat" class="social-link">
                <i class="fab fa-snapchat"></i>
                <span class="tooltip">Snapchat</span>
            </a>
        </div>
        <p class="footer-text">UMBRA PROTOCOL &copy; 2026 // SESSION_TERMINATED</p>
    </footer>

    <script src="index.js"></script>

</body>
</html>