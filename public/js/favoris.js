document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.btn-favori').forEach(btn => {
        btn.addEventListener('click', async () => {
            const soundId = btn.dataset.soundId;
            const res = await fetch(`/controls/${soundId}/favoris`, { method: 'POST' });
            if (!res.ok) return;
            const data = await res.json();

            const icon = btn.querySelector('i');
            if (data.favorised) {
                btn.classList.replace('btn-outline-warning', 'btn-warning');
                if (icon) { icon.classList.remove('bi-star'); icon.classList.add('bi-star-fill'); }
            } else {
                btn.classList.replace('btn-warning', 'btn-outline-warning');
                if (icon) { icon.classList.remove('bi-star-fill'); icon.classList.add('bi-star'); }
            }
        });
    });
});
