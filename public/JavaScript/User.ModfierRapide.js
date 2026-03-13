document.addEventListener('DOMContentLoaded', function () {
    console.log('JS chargé pour la modification rapide !');

    const modal = new bootstrap.Modal(document.getElementById('modalModifierArticle'));
    const form = document.getElementById('formModifierArticle');
    const titreInput = document.getElementById('titreArticle');
    const contenuInput = document.getElementById('contenuArticle');
    const idInput = document.getElementById('articleId');
    const messageBox = document.getElementById('messageUpdate');

    document.addEventListener('click', function (e) {
        const icon = e.target.closest('.modifier-article');
        if (icon) {
            idInput.value = icon.dataset.id;
            titreInput.value = icon.dataset.titre;
            contenuInput.value = icon.dataset.contenu;
            messageBox.innerHTML = '';
            modal.show();
        }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const id = idInput.value;
        const titre = titreInput.value;
        const contenu = contenuInput.value;

        if (!titre || !contenu) {
            messageBox.innerHTML = `<div class="alert alert-danger">Veuillez remplir tous les champs.</div>`;
            return;
        }

        fetch(`/js/modifierTitre/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ titre, contenu })
        })
            .then(res => res.json())
            .then(data => {
                messageBox.innerHTML = `<div class="alert alert-success">Article mis à jour.</div>`;

                const card = document.querySelector(`.card[data-id="${id}"]`);
                const cardTitle = card.querySelector('.article-title');
                const cardContent = card.querySelector('.card-text');

                cardTitle.textContent = data.titre;
                cardContent.textContent = data.contenu;

                setTimeout(() => modal.hide(), 800);
            })
            .catch(err => {
                console.error(err);
                messageBox.innerHTML = `<div class="alert alert-danger">Erreur lors de la mise à jour.</div>`
            });
    });
})