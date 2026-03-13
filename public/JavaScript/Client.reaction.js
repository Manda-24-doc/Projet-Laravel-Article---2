document.addEventListener('DOMContentLoaded', function () {
    const meta = document.querySelector('meta[name="csrf-token"]');
    if (!meta) {
        console.error('CSRF meta absent !');
        return;
    }
    const csrfToken = meta.getAttribute('content');

    const buttons = document.querySelectorAll('.like-btn, .dislike-btn');
    console.log('Nb boutons trouvés :', buttons.length);

    buttons.forEach(btn => {
        btn.setAttribute('type', 'button');

        btn.addEventListener('click', function (e) {
            e.preventDefault();
            console.log('clic sur bouton', this.dataset);

            const article = this.dataset.article;
            const type = this.dataset.type;

            fetch(`/js/client/article/${article}/reaction/${type}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})
            })
                .then(res => {
                    if (!res.ok) {
                        // debugger : affiche le texte (html/redirect) si erreur
                        return res.text().then(text => {
                            console.error('Response non OK', res.status, text);
                            throw new Error('Response non OK: ' + res.status);
                        });
                    }
                    return res.json();
                })
                .then(data => {
                    console.log('Réponse AJAX:', data);

                    const parent = this.closest('.d-flex') || this.parentElement;
                    const counter = parent.querySelector('.reaction-count');
                    if (counter && typeof data.reactions_count !== 'undefined') {
                        counter.textContent = data.reactions_count || '';
                    }

                    const likeBtn = parent.querySelector('.like-btn');
                    const dislikeBtn = parent.querySelector('.dislike-btn');

                    if (data.clientReaction === 'like') {
                        likeBtn.classList.add('btn-success');
                        likeBtn.classList.remove('btn-outline-success');
                        dislikeBtn.classList.remove('btn-danger');
                        dislikeBtn.classList.add('btn-outline-danger');
                    } else if (data.clientReaction === 'dislike') {
                        dislikeBtn.classList.add('btn-danger');
                        dislikeBtn.classList.remove('btn-outline-danger');
                        likeBtn.classList.remove('btn-success');
                        likeBtn.classList.add('btn-outline-success');
                    } else {
                        // null => aucune réaction (toggle off)
                        likeBtn.classList.remove('btn-success');
                        likeBtn.classList.add('btn-outline-success');
                        dislikeBtn.classList.remove('btn-danger');
                        dislikeBtn.classList.add('btn-outline-danger');
                    }
                })
                .catch(err => {
                    console.error('Erreur fetch:', err);
                });
        });
    });
});


