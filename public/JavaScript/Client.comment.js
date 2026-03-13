document.addEventListener('DOMContentLoaded', function () {
    const liens = document.querySelectorAll('.load-contenu');

    liens.forEach(lien => {
        lien.addEventListener('click', function (e) {
            e.preventDefault();

            const articleId = this.dataset.article;
            const contenu = document.getElementById('comments-container-' + articleId);
            if (!lien || !contenu) {
                return;
            }

            if (contenu.style.display === "block") {
                contenu.innerHTML = '';
                contenu.style.display = "none"
                return;
            }

            contenu.style.display = "block";
            contenu.innerHTML = `<div class="d-flex justify-content-center my-3">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden"></span>
                        </div>
                    </div>`;

            fetch(`/js/client/article/${articleId}/commentaire`)
                .then(res => {
                    if (!res.ok) throw new Error("Erreur réseau");
                    return res.text();
                })
                .then(html => {
                    contenu.innerHTML = html;
                })
                .catch(err => {
                    contenu.innerHTML = `<p class="text-danger">Erreur de chargement</p>`
                    console.log("Erreur de fetch", err);
                });
        });
    });
});
