document.addEventListener('DOMContentLoaded', function () {
    console.log("JS bien Chargé pour déconnecter");

    const meta = document.querySelector('meta[name="csrf-token"]');
    if (!meta) {
        console.log("csrf est absent !");
        return;
    }

    const csrfToken = meta.getAttribute('content');
    const deconnexion = document.getElementById('deconnexion');

    deconnexion.addEventListener('click', function (e) {
        e.preventDefault();
        fetch(`/js/client/deconnecter`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'content-type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({}),
        })
            .then(async res => {
                if (!res.ok) {
                    const text = await res.text();
                    console.error('Response non OK', res.status, text);
                    throw new Error('Response non OK: ' + res.status);
                }
                return res.json();
            })
            .then(data => {
                window.location = data.redirect;
            })
            .catch(err => {
                console.error('Erreur fetch:', err);
            });
    });
})