document.addEventListener('DOMContentLoaded', function () {
    console.log('JS Chargé pour la connexion!');

    const meta = document.querySelector('meta[name="csrf-token"]');
    if (!meta) {
        console.log("csrf est absent !");
        return;
    }

    const form = document.getElementById('formConnexionClient');
    const csrfToken = meta.getAttribute('content');
    const messageStatut = document.getElementById('messageConnexion');
    const erreurEmail = document.getElementById('erreurEmail');
    const erreurMdp = document.getElementById('erreurMotDePasse');

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const email = form.querySelector('input[name="email"]').value.trim();
        const mot_de_passe = form.querySelector('input[name="password"]').value.trim();
        erreurEmail.textContent = '';
        erreurMdp.textContent = '';

        fetch(`/js/client/connexion`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'content-type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ email, mot_de_passe }),
        })
            .then(async res => {
                const data = await res.json();
                if (!res.ok) throw data;
                return data;
            })
            .then(data => {
                messageStatut.innerHTML = `<div class="alert alert-success">${data.message}</div>`;

                setTimeout(() => window.location.href = data.redirect, 1000);
            })
            .catch(err => {
                if (err.errors) {
                    if (err.errors.email) {
                        erreurEmail.innerHTML = err.errors.email;
                    }
                    if (err.errors.mot_de_passe) {
                        erreurMdp.innerHTML = err.errors.mot_de_passe;
                    }
                } else {
                    messageStatut.innerHTML = `<div class="alert alert-danger">Erreur inattendue.</div>`;
                }
            });
    });
});
