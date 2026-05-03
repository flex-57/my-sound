document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('audio[data-sound-id]').forEach(audio => {
        let timeout = null;

        audio.addEventListener('play', () => {
            const soundId = audio.dataset.soundId;
            const duration = audio.duration;
            const delay = (duration > 40 ? 40 : duration) * 1000;

            timeout = setTimeout(async () => {
                const res = await fetch(`/controls/${soundId}/played`, { method: 'POST' });
                if (!res.ok) return;
                const data = await res.json();

                // Met à jour le compteur affiché
                document.querySelectorAll('.play-count').forEach(el => {
                    el.textContent = data.played;
                });
            }, delay);
        });

        audio.addEventListener('pause', () => {
            if (timeout) { clearTimeout(timeout); timeout = null; }
        });
    });
});
