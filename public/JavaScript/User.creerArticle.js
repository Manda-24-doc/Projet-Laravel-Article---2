document.addEventListener('DOMContentLoaded', function () {
    console.log('JS chargé pour créer un article.');

    const form = document.getElementById('formCreerArticle');
    const message = document.getElementById('message');

    if (!form) {
        console.error('Formulaire introuvable.');
        return;
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const titre = form.querySelector('input[name="titre"]').value.trim();
        const contenu = form.querySelector('textarea[name="contenu"]').value.trim();

        const categories = Array.from(form.querySelectorAll('select[name="categories[]"] option:checked'))
            .map(opt => opt.value);

        if (!titre || !contenu) {
            message.innerHTML = `<div class="alert alert-danger">Veuillez remplir les champs obligatoires.</div>`;
            return;
        }

        fetch(`/js/articles`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ titre, contenu, categories })
        })
            .then(res => {
                if (!res.ok) throw new Error('Erreur HTTP ' + res.status);
                return res.json();
            })
            .then(data => {
                message.innerHTML = `<div class="alert alert-success">Création réussie.</div>`;
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1000);
            })
            .catch(err => {
                console.error(err);
                message.innerHTML = `<div class="alert alert-danger">Erreur lors de la création de l'article.</div>`;
            });
    });
});
