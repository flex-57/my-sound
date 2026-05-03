document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('comment-form');
    if (!form) return;

    form.addEventListener('submit', async e => {
        e.preventDefault();

        const soundId = form.dataset.soundId;
        const contentEl = document.getElementById('comment-content');
        const content = contentEl.value.trim();
        if (!content) return;

        const body = new FormData();
        body.append('content', content);

        const res = await fetch(`/controls/${soundId}/comment`, { method: 'POST', body });
        if (!res.ok) {
            const err = await res.json();
            alert(err.error ?? 'Erreur lors de l\'envoi du commentaire.');
            return;
        }

        const data = await res.json();

        // Ajoute le commentaire dans la liste
        const list = document.getElementById('comments-list');
        const noComment = document.getElementById('no-comment');
        if (noComment) noComment.remove();

        const div = document.createElement('div');
        div.className = 'd-flex gap-2 mb-3';
        div.innerHTML = `
            <div class="flex-shrink-0">
                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px">
                    <i class="bi bi-person text-white"></i>
                </div>
            </div>
            <div>
                <strong>${data.pseudo}</strong>
                <small class="text-muted ms-1">${data.createdAt}</small>
                <p class="mb-0">${data.content}</p>
            </div>`;
        list.appendChild(div);

        // Cache le formulaire
        form.remove();
    });
});
