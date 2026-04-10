// js/timer.js - La solution unique
document.addEventListener('DOMContentLoaded', () => {
    // 1. On cherche le paramètre "newgame" dans l'URL de la page actuelle.
    const urlParams = new URLSearchParams(window.location.search);
    const isNewGame = urlParams.get('newgame');

    // 2. Si le paramètre "?newgame=true" est trouvé, on réinitialise le chrono.
    if (isNewGame === 'true') {
        localStorage.removeItem('gameStartTime');
    }

    // 3. Le reste de la logique du chrono (inchangée)
    const timerDisplay = document.getElementById('global-timer');
    if (!timerDisplay) return;

    let gameStartTime = localStorage.getItem('gameStartTime');

    if (!gameStartTime) {
        gameStartTime = Date.now().toString();
        localStorage.setItem('gameStartTime', gameStartTime);
    }

    function updateTimer() {
        const startTime = parseInt(gameStartTime, 10);
        const elapsedTime = Math.floor((Date.now() - startTime) / 1000);

        const minutes = Math.floor(elapsedTime / 60).toString().padStart(2, '0');
        const seconds = (elapsedTime % 60).toString().padStart(2, '0');

        timerDisplay.textContent = `Temps : ${minutes}:${seconds}`;
    }

    setInterval(updateTimer, 1000);
    updateTimer();
});