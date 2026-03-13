document.addEventListener('DOMContentLoaded', function () {
    console.log('JS chargé pour les classements des articles');

    const boutonClassement = document.getElementById('boutonClassement');
    const contenu = document.querySelector('.ListesArticleAimer');

    boutonClassement.addEventListener('click', function (e) {
        e.preventDefault();

        if (contenu.style.display === "block") {
            contenu.innerHTML = '';
            contenu.style.display = "none"
            return;
        }

        contenu.style.display = "block";
        fetch(`/js/Articles/Classement`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(async res => {
                const data = await res.text();
                if (!res.ok) throw data;
                return data;
            })
            .then(data => {
                contenu.innerHTML = data;
                console.log(compteur);
            })
            .catch(err => {
                console.log("Erreur dans fetch ", err);
            })
    });
});