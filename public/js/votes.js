document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.btn-like').forEach(btn => {
        btn.addEventListener('click', async () => {
            const soundId = btn.dataset.soundId;
            const res = await fetch(`/controls/${soundId}/like`, { method: 'POST' });
            if (!res.ok) return;
            const data = await res.json();

            const countEl = btn.querySelector('.like-count');
            if (countEl) countEl.textContent = data.likes;

            btn.classList.toggle('btn-success', data.liked);
            btn.classList.toggle('btn-outline-success', !data.liked);

            // Si le dislike est actif, on le désactive visuellement
            const dislikeBtn = document.querySelector(`.btn-dislike[data-sound-id="${soundId}"]`);
            if (dislikeBtn && data.liked) {
                dislikeBtn.classList.remove('btn-danger');
                dislikeBtn.classList.add('btn-outline-danger');
            }
        });
    });

    document.querySelectorAll('.btn-dislike').forEach(btn => {
        btn.addEventListener('click', async () => {
            const soundId = btn.dataset.soundId;
            const res = await fetch(`/controls/${soundId}/dislike`, { method: 'POST' });
            if (!res.ok) return;
            const data = await res.json();

            const countEl = btn.querySelector('.dislike-count');
            if (countEl) countEl.textContent = data.dislikes;

            btn.classList.toggle('btn-danger', data.disliked);
            btn.classList.toggle('btn-outline-danger', !data.disliked);

            const likeBtn = document.querySelector(`.btn-like[data-sound-id="${soundId}"]`);
            if (likeBtn && data.disliked) {
                likeBtn.classList.remove('btn-success');
                likeBtn.classList.add('btn-outline-success');
            }
        });
    });
});
