// Utilisation d'un objet pour mieux structurer notre code
const Game = {
    // --- Configuration ---
    timerDuration: 300, // 300 secondes = 5 minutes
    timerInterval: null,
    
    // --- Éléments du DOM ---
    timerDisplay: document.getElementById('timer'),
    consoleInput: document.getElementById('console-input'),
    consoleOutput: document.getElementById('console-output'),
    readDocButton: document.getElementById('read-doc'),
    docFeedback: document.getElementById('doc-feedback'),
    finalForm: document.getElementById('final-form'),
    finalCodeInput: document.getElementById('final-code'),
    finalErrorMessage: document.getElementById('final-error-message'),

    // --- Logique du jeu ---
    correctFinalCode: '42-CARTE',

    init() {
        localStorage.removeItem('firewallAccessKey');
        
        // LA LIGNE CRUCIALE À AJOUTER :
        // Elle garantit que le statut "copié" est réinitialisé à chaque partie.
        localStorage.removeItem('keyCopied'); 

        this.startTimer();
        this.addEventListeners();
    },

    addEventListeners() {
        this.consoleInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                this.handleCommand(this.consoleInput.value);
                this.consoleInput.value = '';
            }
        });

        this.readDocButton.addEventListener('click', () => this.handleReadDoc());

        this.finalForm.addEventListener('submit', (e) => {
            e.preventDefault();
            this.checkFinalCode();
        });
    },

    startTimer() {
        let timeLeft = this.timerDuration;

        this.timerInterval = setInterval(() => {
            timeLeft--;
            const minutes = Math.floor(timeLeft / 60).toString().padStart(2, '0');
            const seconds = (timeLeft % 60).toString().padStart(2, '0');
            this.timerDisplay.textContent = `Temps restant : ${minutes}:${seconds}`;

            if (timeLeft <= 0) {
                clearInterval(this.timerInterval);
                window.location.href = 'echec.html';
            }
        }, 1000);
    },

    handleCommand(command) {
        command = command.trim().toLowerCase();
        let output = `> ${command}\n`;
        let textToType = "";
        
        switch (command) {
            case 'help':
                textToType = "Commandes : 'help', 'scan_network' (énigme), 'scan_in-depth' (indice), 'scan_last_resort' (indice).";
                break;
            case 'scan_in-depth':
                textToType = "Analyse en profondeur... Indice trouvé :\n'Le mot à trouver est un ancien objet presque inutilisé de nos jours.'";
                break;
            case 'scan_last_resort':
                textToType = "Analyse de dernier recours... Indice final débloqué :\n'L'objet à trouver permet de se repérer dans l'espace.'";
                break;
            case 'scan_network':
                textToType = "Analyse... Énigme trouvée :\n'J'ai des villes, sans maisons. Des montagnes, sans arbres. De l'eau, sans poissons. Qui suis-je ?'";
                break;
            case 'carte':
            case 'CARTE':
            case 'Carte':
                textToType = "Analyse du mot-clé... Mot clé intercepté :\nVous avez résolu cette énigme. Bravo à vous !";
                break;
            default:
                textToType = `Erreur : commande inconnue.`;
        }
        
        this.typeWriterEffect(output + textToType);
    },
    
    typeWriterEffect(text) {
        this.consoleOutput.textContent = "";
        let i = 0;
        const speed = 20; // Vitesse en ms
        
        function type() {
            if (i < text.length) {
                document.getElementById('console-output').textContent += text.charAt(i);
                i++;
                setTimeout(type, speed);
            }
        }
        type();
    },

    handleReadDoc() {
        // --- On retire le drapeau de copie au cas où il existerait déjà ---
        localStorage.removeItem('keyCopied');

        const accessKeyContainer = document.getElementById('access-key-container');
        const accessKeyDisplay = document.getElementById('access-key-display');
        const copyBtn = document.getElementById('copy-key-btn');
        
        // --- Génération et stockage de la clé ---
        const accessKey = `UMBRA-KEY-${Math.random().toString(36).substring(2, 9).toUpperCase()}`;
        localStorage.setItem('firewallAccessKey', accessKey);

        // --- Affichage des nouveaux éléments ---
        accessKeyDisplay.value = accessKey;
        accessKeyContainer.style.display = 'block';
        this.docFeedback.textContent = "Clé de session générée. GARDEZ-LA en MÉMOIRE pour l'utiliser à l'étape suivante.";
        this.readDocButton.disabled = true;

        // --- Ajout : détection du Ctrl+C ou clic droit > Copier ---
        accessKeyDisplay.addEventListener('copy', () => {
            localStorage.setItem('keyCopied', 'true');
            this.docFeedback.textContent = "Clé de session copiée dans le presse-papiers !";
            this.docFeedback.style.color = 'var(--success-color)';
            copyBtn.textContent = "Copié !";
            copyBtn.disabled = true;
        });
    },

    checkFinalCode() {
        const enteredCode = this.finalCodeInput.value.trim().toUpperCase();
        if (enteredCode === this.correctFinalCode) {
            // Suppression de la vérification de la clé :
            this.finalErrorMessage.textContent = 'ACCÈS AUTORISÉ. REDIRECTION VERS LE MODULE PARE-FEU...';
            this.finalErrorMessage.style.color = 'var(--primary-color)';
            clearInterval(this.timerInterval); // On arrête le timer
            setTimeout(() => window.location.href = 'pare-feu.html', 2000);
        } else {
            this.finalErrorMessage.textContent = 'CODE D\'ACCÈS INCORRECT.';
        }
    }
};

// Lancement du jeu
document.addEventListener('DOMContentLoaded', () => Game.init());