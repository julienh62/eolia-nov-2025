// Assurez-vous que le code est exécuté après le chargement complet du document
document.addEventListener("DOMContentLoaded", function() {
    // Sélectionnez le formulaire
    console.log("FormSearchPayment : Le DOM est chargé");
    const searchForm = document.querySelector('#searchForm');
    const loadingIndicator = document.getElementById('loadingIndicator');
    const loader = document.createElement('div');
    loader.classList.add('loader');
    loadingIndicator.appendChild(loader);
    const noResultsMessage = document.createElement('p');
    noResultsMessage.textContent = 'Aucune séance ne correspond à votre demande.';

    // Ajouter une variable pour suivre l'état du chargement
    let isLoading = false;
    //console.log("isLoading: " + isLoading);

    // Fonction pour afficher le loader et le message "Nous lançons votre recherche"
    function showLoading() {
        isLoading = true;
       // console.log("FormSearchActivity : Affichage du loader et du message de chargement showLoading");
        loadingIndicator.style.display = 'block';
    }

    // Fonction pour masquer le loader et le message "Nous lançons votre recherche"
    function hideLoading() {
        isLoading = false;
        //console.log("FormSearchActivity : Masquage du loader et du message de chargement");
        loadingIndicator.style.display = 'none';
       // console.log("isLoading: " + isLoading);
    }

    // Ajoutez un gestionnaire d'événements pour l'événement de soumission du formulaire
    searchForm.addEventListener('submit', function(event) {
        // Empêchez le comportement par défaut du formulaire (soumission traditionnelle)
        event.preventDefault();

        // Afficher le loader et le message "Nous lançons votre recherche"
        showLoading();

        // Collectez les données du formulaire
        const formData = new FormData(searchForm);

        // Créez une chaîne de requête en encodant les données du formulaire
        const queryString = new URLSearchParams(formData).toString();

        //console.log("FormSearchActivity : QueryString :", queryString);

        // Envoyez une requête fetch GET avec la chaîne de requête
        fetch('/filterDate?' + queryString, {
            method: 'GET'
        })
        .then(response => response.json())
        .then(data => {
            console.log("FormSearchPayment : Données reçues :", data);

            // Sélectionnez l'élément où vous souhaitez afficher les résultats
            const paymentList = document.querySelector('#paymentList');

            // Effacez tout contenu précédent
            paymentList.innerHTML = '';

            // Vérifiez si la liste de payments est vide
            if (data.payments.length === 0) {
                // Affichez le message "Aucun paiement ne correspond à votre demande"
                console.log("FormSearchPayment : Aucune paiement ne correspond à votre demande.");
                paymentList.appendChild(noResultsMessage);
            } else {
                // Parcourez les calendriers filtrés et créez des éléments HTML pour les afficher
                data.payments.forEach((payment, index) => {
                    const paymentItem = document.createElement('div');
                    paymentItem.classList.add('payment-item');

                    // Créez du contenu HTML pour chaque calendrier avec un lien vers les détails de la séance
                    paymentItem.innerHTML = `
                    <a href="${payment.url}" style="display: flex; flex-direction: row;">
                        <div style="flex: 1;">
                            <p><strong>Value:</strong> ${payment.value} €</p>
                            <p><strong>Type de paiement:</strong> ${payment.title}</p>
                            <p><strong>Nom du client:</strong> ${payment.fullName}</p>
                            <p><strong>Email:</strong> ${payment.email}</p>
                            <p><strong>Date du paiement:</strong> ${payment.formattedStartDate}</p>
                        </div>
                        <div>
                            <p>Voir le détail du paiement</p>
                        </div>
                    </a>
                `;
                
                    // Ajoutez l'élément du calendrier à la liste
                    paymentList.appendChild(paymentItem);

                    // Ajoutez une ligne horizontale entre chaque résultat, sauf pour le dernier élément
                    if (index < data.payments.length - 1) {
                        const separator = document.createElement('hr');
                        paymentList.appendChild(separator);
                    }

                     // Affichez l'URL de la séance dans la console
                     console.log("URL de la séance :", payment.url);
                });
            }

            // Masquer le loader et le message "Nous lançons votre recherche"
            hideLoading();
        })
        .catch(error => {
            console.error('Erreur lors de la récupération des données filtrées :', error);
            // Masquer le loader et le message "Nous lançons votre recherche"
            hideLoading();
        });
    });
});
