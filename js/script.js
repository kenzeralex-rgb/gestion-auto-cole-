// Scripts pour l'application CREM Solution

document.addEventListener('DOMContentLoaded', function() {
    // Fonction de confirmation de suppression
    function confirmDelete(e) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer ce stagiaire? Cette action ne peut pas être annulée.')) {
            e.preventDefault();
        }
    }

    // Ajouter la confirmation de suppression à tous les boutons supprimer
    const deleteButtons = document.querySelectorAll('a[href*="supprimer_stagiaire"]');
    deleteButtons.forEach(function(btn) {
        btn.addEventListener('click', confirmDelete);
    });

    // Formatage automatique du téléphone
    const phoneInput = document.getElementById('telephone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                if (value.length <= 2) {
                    value = value;
                } else if (value.length <= 5) {
                    value = value.slice(0, 2) + ' ' + value.slice(2);
                } else if (value.length <= 8) {
                    value = value.slice(0, 2) + ' ' + value.slice(2, 5) + ' ' + value.slice(5);
                } else {
                    value = value.slice(0, 2) + ' ' + value.slice(2, 5) + ' ' + value.slice(5, 8) + ' ' + value.slice(8, 10);
                }
            }
            e.target.value = value;
        });
    }

    // Validation du formulaire côté client
    const forms = document.querySelectorAll('form');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const nom = form.querySelector('[name="nom"]');
            const prenom = form.querySelector('[name="prenom"]');
            const email = form.querySelector('[name="email"]');
            const dateDebut = form.querySelector('[name="date_debut"]');
            const dateFin = form.querySelector('[name="date_fin"]');

            let isValid = true;

            if (nom && nom.value.trim() === '') {
                alert('Le nom est obligatoire');
                isValid = false;
            }

            if (prenom && prenom.value.trim() === '') {
                alert('Le prénom est obligatoire');
                isValid = false;
            }

            if (email && !validateEmail(email.value)) {
                alert('Veuillez entrer une adresse email valide');
                isValid = false;
            }

            if (dateDebut && dateFin && dateDebut.value && dateFin.value) {
                const debut = new Date(dateDebut.value);
                const fin = new Date(dateFin.value);
                if (debut >= fin) {
                    alert('La date de début doit être avant la date de fin');
                    isValid = false;
                }
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    });

    // Fonction de validation d'email
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    // Ajouter une animation aux cartes
    const cards = document.querySelectorAll('.card');
    cards.forEach(function(card) {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Gérer les messages de succès/erreur
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        // Faire disparaître les alertes après 5 secondes
        setTimeout(function() {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(function() {
                alert.style.display = 'none';
            }, 500);
        }, 5000);
    });

    // Ajouter un événement pour activer/désactiver les champs en fonction du statut
    const statusSelect = document.querySelector('[name="statut"]');
    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            // Vous pouvez ajouter ici une logique personnalisée basée sur le statut
            console.log('Statut changé à: ' + this.value);
        });
    }

    // Impression de détails
    const printBtn = document.querySelector('.print-btn');
    if (printBtn) {
        printBtn.addEventListener('click', function() {
            window.print();
        });
    }

    // Recherche en temps réel (optionnel)
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            // Vous pouvez ajouter ici une recherche en temps réel avec AJAX
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                // Implémentation de la recherche
            }, 500);
        });
    }
});

// Fonction pour exporter en CSV (optionnel)
function exportTableToCSV(filename) {
    const csv = [];
    const rows = document.querySelectorAll('table tr');

    rows.forEach(function(row) {
        const cols = row.querySelectorAll('td, th');
        const csvRow = [];

        cols.forEach(function(col) {
            csvRow.push(col.innerText);
        });

        csv.push(csvRow.join(','));
    });

    downloadCSV(csv.join('\n'), filename);
}

function downloadCSV(csv, filename) {
    const csvFile = new Blob([csv], { type: 'text/csv' });
    const downloadLink = document.createElement('a');
    downloadLink.href = URL.createObjectURL(csvFile);
    downloadLink.download = filename;
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}
