// Quand un lecteur démarre, met les autres en pause
document.addEventListener('DOMContentLoaded', () => {
    const players = document.querySelectorAll('audio');

    players.forEach(audio => {
        audio.addEventListener('play', () => {
            players.forEach(other => {
                if (other !== audio) {
                    other.pause();
                    other.currentTime = 0;
                }
            });
        });
    });
});
