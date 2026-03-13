document.addEventListener('DOMContentLoaded', function () {
    console.log('JS chargé pour l\'authentification');

    const meta = document.querySelector('meta[name="csrf-token"]');
    if (!meta) {
        console.log('Csrf token est absent !');
        return;
    }

    const form = document.getElementById('formConnexion');
    const message = document.getElementById('messageConnexion');
    const csrfToken = meta.getAttribute('content');

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const email = form.querySelector('input[name="email"]').value.trim();
        const mot_de_passe = form.querySelector('input[name="password"]').value.trim();

        message.innerHTML = `<div class="text-info text-center">Chargement en cours...</div>`;

        if (!email || !mot_de_passe) {
            message.innerHTML = `<div class="alert alert-danger">Veuillez remplir les champs.</div>`;
            return;
        }

        fetch(`/js/login`, {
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
                message.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                setTimeout(() => window.location.href = data.redirect, 800);
            })
            .catch(err => {
                if (err.errors) {
                    message.innerHTML = Object.values(err.errors)
                        .map(e => `<div class="alert alert-danger">${e}</div>`)
                        .join('');
                } else {
                    message.innerHTML = `<div class="alert alert-danger">Erreur inattendue.</div>`;
                }
            });
    });
});