document.addEventListener('DOMContentLoaded', function () {
    console.log("JS chargé !!");

    const meta = document.querySelector('meta[name="csrf-token"]');
    if (!meta) {
        console.log('Csrf absent !');
        return;
    }

    const csrfToken = meta.getAttribute('content');

    document.addEventListener('click', function (e) {
        if (e.target.closest('.ajoutComment')) {
            e.preventDefault();

            const bouton = e.target.closest('.ajoutComment');
            const articleId = bouton.dataset.article;
            const form = bouton.closest('form');
            const textarea = form.querySelector('textarea[name="commentaire"]');
            const contenu = textarea.value.trim();

            if (!contenu) {
                alert('Veuillez écrire le commentaire !');
                return;
            }

            fetch(`/js/client/Ajouter/commentaire/${articleId}`, {
                method: 'POST',
                headers: {
                    'content-type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ commentaire: contenu }),
            })
                .then(res => res.json())
                .then(data => {
                    textarea.value = '';

                    const list = form.parentElement.querySelector('.comment-list');
                    const p = document.createElement('p');
                    p.innerHTML = `
                        <strong class="me-4 text-primary">${data.commentaire.client?.pseudo || 'Vous'}</strong>
                        ${data.commentaire.contenu}
                        <span class="float-end text-muted" style="font-size: 12px">
                            <i>${data.commentaire.created_at ?? new Date().toISOString().slice(0, 10)}</i>
                        </span>`;
                    list.append(p);

                    const nbrComment = document.querySelector(`[data-article="${articleId}"] #nbrComment`);
                    if (nbrComment && nbrComment !== 'undefined') {
                        nbrComment.textContent = data.commentaires_count;
                    }
                })
                .catch(err => console.log('Erreur fetch: ', err));
        }
    });
});
