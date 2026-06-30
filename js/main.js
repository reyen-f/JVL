// js/main.js - Améliorations côté navigateur

// --- Confirmation avant certains liens ---
document.querySelectorAll('[data-confirm]').forEach(function (lien) {
    lien.addEventListener('click', function (event) {
        if (!confirm(lien.getAttribute('data-confirm'))) {
            event.preventDefault();
        }
    });
});

// --- Recherche en AJAX sur la page d'accueil ---
var formRecherche = document.getElementById('form-recherche');
var resultats = document.getElementById('resultats');

// On n'active l'AJAX que si on est bien sur la page d'accueil
if (formRecherche && resultats) {

    var minuteur; // permet d'attendre un peu après la frappe

    // Va chercher les résultats sur le serveur et les affiche
    function lancerRecherche() {
        // On transforme les champs du formulaire en paramètres d'URL
        var donnees = new URLSearchParams(new FormData(formRecherche));
        var url = '/JVL/annonces/recherche_ajax.php?' + donnees.toString();

        // fetch = envoie la requête en arrière-plan
        fetch(url)
            .then(function (reponse) {
                return reponse.text(); // on récupère le HTML renvoyé
            })
            .then(function (html) {
                resultats.innerHTML = html; // on remplace les cartes affichées
            });
    }

    // À chaque modification d'un champ, on relance (après un petit délai de 0,3s)
    formRecherche.addEventListener('input', function () {
        clearTimeout(minuteur);
        minuteur = setTimeout(lancerRecherche, 300);
    });

    // Si on appuie sur Entrée / "Rechercher", on évite le rechargement classique
    formRecherche.addEventListener('submit', function (event) {
        event.preventDefault();
        lancerRecherche();
    });
}