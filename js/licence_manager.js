class LicenceManager {
    constructor() {
        this.apiUrl = '.?page=api_licence';
        this.idEntreprise = null;
        this.init();
    }

    init() {
        this.chargerLicence();
        setInterval(() => this.mettreAJourStatut(), 60000); // Mise à jour chaque minute
    }

    chargerLicence() {
        fetch(`${this.apiUrl}&action=list&id_entreprise=${this.idEntreprise}`)
            .then(r => r.json())
            .then(data => {
                if(data.success && data.data.length > 0) {
                    this.afficherLicence(data.data[0]);
                } else {
                    this.afficherPeriodeEssai();
                }
            })
            .catch(err => console.error('Erreur:', err));
    }

    afficherLicence(licence) {
        // Afficher le numéro de licence par segments
        const numero = licence.numero_licence;
        const segments = numero.split('-');
        
        segments.forEach((seg, index) => {
            const elem = document.getElementById(`seg-${index + 1}`);
            if(elem) elem.textContent = seg;
        });

        // Afficher la date d'expiration
        const dateExp = new Date(licence.date_expiration_licence);
        document.getElementById('date-expiration').textContent = 
            dateExp.toLocaleDateString('fr-FR');

        // Mettre à jour le statut
        this.verifierStatut(numero);

        // Masquer la période d'essai
        const periodeEssai = document.getElementById('periode-essai');
        if(periodeEssai) periodeEssai.style.display = 'none';
    }

    afficherPeriodeEssai() {
        const periodeEssai = document.getElementById('periode-essai');
        if(periodeEssai) {
            periodeEssai.style.display = 'block';
            this.demarrerDecompte();
        }
    }

    verifierStatut(numero) {
        fetch(`${this.apiUrl}&action=status&numero=${numero}`)
            .then(r => r.json())
            .then(data => {
                const elem = document.getElementById('statut-licence');
                if(elem) {
                    const statuts = {
                        'active': { texte: 'Statut: Actif', classe: 'statut-active' },
                        'expiring_soon': { texte: 'Statut: Expire bientôt', classe: 'statut-expiring' },
                        'expired': { texte: 'Statut: Expiré', classe: 'statut-expired' }
                    };
                    
                    const statut = statuts[data.status] || statuts['active'];
                    elem.textContent = statut.texte;
                    elem.className = statut.classe;
                }
            });
    }

    mettreAJourStatut() {
        const segments = document.querySelectorAll('#numero-licence .seg');
        if(segments[0] && segments[0].textContent) {
            const numero = Array.from(segments).map(s => s.textContent).join('-');
            this.verifierStatut(numero);
        }
    }

    genererNouvelleLicence() {
        if(confirm('Êtes-vous sûr de vouloir générer une nouvelle licence?')) {
            fetch(this.apiUrl + '&action=create', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id_entreprise=${this.idEntreprise}&duree=12`
            })
            .then(r => r.json())
            .then(data => {
                if(data.success) {
                    alert('Nouvelle licence générée: ' + data.licence);
                    this.chargerLicence();
                } else {
                    alert('Erreur lors de la génération');
                }
            });
        }
    }

    renouvelerLicence() {
        const segments = document.querySelectorAll('#numero-licence .seg');
        const numero = Array.from(segments).map(s => s.textContent).join('-');

        if(!numero || numero.includes('')) {
            alert('Aucune licence trouvée');
            return;
        }

        const duree = prompt('Durée de renouvellement (mois):', '12');
        if(duree) {
            fetch(this.apiUrl + '&action=renew', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `numero=${numero}&duree=${duree}`
            })
            .then(r => r.json())
            .then(data => {
                if(data.success) {
                    alert('Licence renouvelée avec succès');
                    this.chargerLicence();
                } else {
                    alert('Erreur lors du renouvellement');
                }
            });
        }
    }

    afficherDetailsLicence() {
        const segments = document.querySelectorAll('#numero-licence .seg');
        const numero = Array.from(segments).map(s => s.textContent).join('-');

        fetch(`${this.apiUrl}&action=validate&numero=${numero}`)
            .then(r => r.json())
            .then(data => {
                if(data.success) {
                    const licence = data.data;
                    alert(`Détails Licence\n\n` +
                        `Numéro: ${licence.numero_licence}\n` +
                        `Entreprise: ${licence.id_entreprise}\n` +
                        `Durée: ${licence.duree_entreprise_licence} mois\n` +
                        `Création: ${new Date(licence.date_abonnement_licence).toLocaleDateString('fr-FR')}\n` +
                        `Expiration: ${new Date(licence.date_expiration_licence).toLocaleDateString('fr-FR')}`
                    );
                }
            });
    }

    acheterLicence() {
        alert('Redirection vers la page de paiement...');
        // window.location.href = 'payment_page.php';
    }

    demarrerDecompte() {
        const decompte = document.getElementById('decompte');
        if(!decompte) return;

        let secondes = 86400; // 24h en secondes (exemple)
        
        const interval = setInterval(() => {
            const heures = Math.floor(secondes / 3600);
            const minutes = Math.floor((secondes % 3600) / 60);
            const secs = secondes % 60;
            
            decompte.textContent = 
                `${String(heures).padStart(2, '0')} : ${String(minutes).padStart(2, '0')} : ${String(secs).padStart(2, '0')}`;
            
            if(secondes <= 0) clearInterval(interval);
            secondes--;
        }, 1000);
    }
}

// Initialiser au chargement
document.addEventListener('DOMContentLoaded', () => {
    window.licenceManager = new LicenceManager();
});