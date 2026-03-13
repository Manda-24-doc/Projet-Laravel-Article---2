document.addEventListener('DOMContentLoaded', function () {
    console.log("Scroll infini + recherche activés !");

    let page = 1;
    let enChargement = false;
    let finDesArticles = false;

    const zoneArticles = document.getElementById('articles-container');
    const chargement = document.getElementById('chargement');
    const inputMotCle = document.querySelector('input[name="motCle"]');
    const selectTri = document.querySelector('select[name="tri"]');

    let timeout = null; // Pour retarder la recherche

    function chargerArticles(reset = false) {
        if (enChargement || (finDesArticles && !reset)) return;

        const motCle = inputMotCle ? inputMotCle.value.trim() : '';
        const tri = selectTri ? selectTri.value : '';

        if (reset) {
            page = 1;
            finDesArticles = false;
            zoneArticles.innerHTML = ''; // on vide le contenu avant la nouvelle recherche
        }

        enChargement = true;
        chargement.style.display = 'block';
        chargement.innerHTML = '<span>Chargement...</span>';

        fetch(`/js/articles/Article?page=${page}&motCle=${encodeURIComponent(motCle)}&tri=${encodeURIComponent(tri)}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(res => {
                if (!res.ok) throw new Error("Erreur réseau");
                return res.json();
            })
            .then(data => {
                // Si la requête indique la fin des résultats
                if (data.fin) {
                    finDesArticles = true;
                    chargement.innerHTML = '<small>Fin des résultats.</small>';
                    return;
                }

                // Ajouter les nouveaux articles
                zoneArticles.insertAdjacentHTML('beforeend', data.html);
                chargement.style.display = 'none';
                page++;
            })
            .catch(err => {
                console.error(err);
                chargement.innerHTML = '<small class="text-danger">Erreur de chargement</small>';
            })
            .finally(() => {
                enChargement = false;
            });
    }
    if (inputMotCle) {
        inputMotCle.addEventListener('input', () => {
            clearTimeout(timeout);
            timeout = setTimeout(() => chargerArticles(true), 400); // 0.4s pour éviter les appels excessifs
        });
    }

    if (selectTri) {
        selectTri.addEventListener('change', () => chargerArticles(true));
    }
    window.addEventListener('scroll', () => {
        const hauteurTotale = document.documentElement.scrollHeight;
        const positionActuelle = window.innerHeight + window.scrollY;

        // Si on approche du bas de la page
        if (positionActuelle >= hauteurTotale - 100) {
            chargerArticles();
        }
    });

    chargerArticles(true);
});
