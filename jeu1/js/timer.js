// js/timer.js 
document.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('newgame') === 'true') {
        localStorage.removeItem('gameStartTime');
        urlParams.delete('newgame');
        const nextQuery = urlParams.toString();
        const nextUrl = `${window.location.pathname}${nextQuery ? `?${nextQuery}` : ''}${window.location.hash}`;
        window.history.replaceState({}, '', nextUrl);
    }

    let timerDisplay = document.getElementById('global-timer');
    if (!timerDisplay) {
        timerDisplay = document.createElement('div');
        timerDisplay.id = 'global-timer';
        document.body.appendChild(timerDisplay);
    }

    let gameStartTime = localStorage.getItem('gameStartTime');
    if (!gameStartTime) {
        gameStartTime = Date.now().toString();
        localStorage.setItem('gameStartTime', gameStartTime);
    }

    const startTime = Number.parseInt(gameStartTime, 10);
    if (Number.isNaN(startTime)) {
        localStorage.removeItem('gameStartTime');
        return;
    }

    function updateTimer() {
        const elapsedTime = Math.max(0, Math.floor((Date.now() - startTime) / 1000));
        const minutes = Math.floor(elapsedTime / 60).toString().padStart(2, '0');
        const seconds = (elapsedTime % 60).toString().padStart(2, '0');
        timerDisplay.textContent = `Temps écoulé : ${minutes}:${seconds}`;
    }

    updateTimer();
    setInterval(updateTimer, 1000);
});