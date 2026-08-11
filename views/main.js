// gestion des fonctionnalités de l'interface d'authentification
if(document.getElementById("interface-authentification")!=null){

    // Le formulaire n'est pas soumis lorsque les mots de passe ne correspondent pas
    let buttonReg=document.getElementsByName("register")[0]
    // buttonReg.addEventListener("click", ()=>{
        window.onsubmit=(e)=>{
            // e.preventDefault()
            console.log(e.target.classList[1]=="register")
            if(e.target.classList[1]=="register"){
                if(pwd2.value!=pwd.value){
                    e.preventDefault()
                    notif("Oups! Les deux mots de passe ne correspondent pas")
                }
            }
        }
    // })

    // verification instantanée de la correspondance des mots de passe
    let goodConfirmPwd=document.querySelector("#pwd2~ .etat-champ>.valid")
    let badConfirmPwd=document.querySelector("#pwd2~ .etat-champ>.unvalid")

    pwd2.addEventListener("input", ()=>{
        if(pwd2.value!=pwd.value){
            goodConfirmPwd.style.transform="translateY(-200%) rotate(360deg)"
            badConfirmPwd.style.transform="translateY(0) rotate(0)"
        }else{
            goodConfirmPwd.style.transform="translateY(0) rotate(0)"
            badConfirmPwd.style.transform="translateY(200%) rotate(360deg)"
        }
    })

    pwd2.addEventListener("change", ()=>{
        if(pwd2.value==""){
            goodConfirmPwd.style.transform="translateY(-200%) rotate(360deg)"
            badConfirmPwd.style.transform="translateY(200%) rotate(360deg)"
        }
    })
}


// gestion des fonctionnalités de l'interface principale
if(document.getElementById("name-entreprise")!=null){

    // header
    let color=["#222222", "#1d6494", "#de6b17", "#6c2007", "#076c2e", "#074e6c", "#3b076c", "#6c0727"]
    let i=Math.round(Math.random()*(color.length-1))
    let bg=color[i]
    document.getElementById("apropos-compte").style.background=bg
    console.log(i, bg)

    // 
    let optCompte=document.querySelectorAll("header>#apropos-compte>#infos-compte>label")
    let btnApropos=document.querySelector("#btn-apropos-compte")

    for(let i=0; i<optCompte.length; i++){
        optCompte[i].addEventListener("click", ()=>{
            btnApropos.checked=false
        })
    }

    // gestion des themes
    let app=document.documentElement
    let btnThemeSysteme=document.getElementById("theme-systeme")
    let btnThemeClair=document.getElementById("theme-clair")
    let btnThemeSombre=document.getElementById("theme-sombre")

    btnThemeSysteme.addEventListener("change", ()=>{
        if(btnThemeSysteme.checked){
            localStorage.setItem("theme", "systeme")
            changeTheme()
        }
    })
    btnThemeClair.addEventListener("change", ()=>{
        if(btnThemeClair.checked){
            localStorage.setItem("theme", "clair")
            changeTheme()
        }
    })
    btnThemeSombre.addEventListener("change", ()=>{
        if(btnThemeSombre.checked){
            localStorage.setItem("theme", "sombre")
            changeTheme()
        }
    })

    function changeTheme(){
        if(localStorage.getItem("theme")=="sombre"){
            btnThemeSombre.checked=true
            app.classList.add("dark")
        }else{
            if(localStorage.getItem("theme")=="clair"){
                btnThemeClair.checked=true
            }else{
                btnThemeSysteme.checked=true
            }
            app.classList.remove("dark")
        }
    }

    changeTheme()

    // gestion des langues
    let langues=document.getElementsByClassName("langue")
    let selectLang
    let allLang

    function selectApplyLang(){
        setInterval(() => {

            selectLang=document.getElementsByClassName("container__Wrapper-sc-da66369c-0")[0]

            allLang=document.getElementsByClassName("dropdown-item__Wrapper-sc-cb18664f-0")

            if(selectLang!=undefined && allLang!=undefined){
                clearTimeout(idSelectApplyLang)
            }

        }, 1000);
    }

    const idSelectApplyLang=setTimeout(selectApplyLang, 100)

    for (let i=0; i<langues.length; i++){
        langues[i].onchange=()=>{
            if(langues[i].checked){
                selectLang.click()
                allLang[i].click()
                changeLanguage()
            }
        }
        
    }

    function changeLanguage(){
        keyCurrentLang=JSON.parse(localStorage.getItem("WebsiteTranslator.language.0f60c974-7507-4760-8295-b2199b651910"))
        if(keyCurrentLang!=null){
            if(Object.keys(keyCurrentLang).length>1){
                if(keyCurrentLang.value=="en-US"){
                    langues[1].checked=true
                }else if(keyCurrentLang.value=="es-ES"){
                    langues[2].checked=true
                }else if(keyCurrentLang.value=="pt-PT"){
                    langues[3].checked=true
                }else if(keyCurrentLang.value=="ar-EG"){
                    langues[4].checked=true
                }
            }else{
                langues[0].checked=true
            }
        }
    }

    changeLanguage()


    // selection automatique de la page d'interface principale
    let btnOpr=document.getElementsByName("btn-opr")

    if(localStorage.getItem("nCurrentPage")==null){
        localStorage.setItem("nCurrentPage", 0)
    }

    for(let i=0; i<btnOpr.length; i++){
        btnOpr[i].addEventListener("change", ()=>{
            if(btnOpr[i].checked){
                localStorage.setItem("nCurrentPage", i)
            }
        })     
    }

    btnOpr[localStorage.getItem("nCurrentPage")].checked=true


}
class LicenceManager {
    constructor() {
        this.apiUrl = '.?page=api_licence';
        this.idEntreprise = null;
        this.init();
    }

    init() {
        this.getIdEntreprise().then(() => {
            this.chargerLicence();
            setInterval(() => this.mettreAJourStatut(), 60000); // Mise à jour chaque minute
        });
    }

    getIdEntreprise() {
        return fetch('.?page=api_licence&action=get_id')
            .then(r => r.json())
            .then(data => {
                this.idEntreprise = data.id_entreprise || null;
            })
            .catch(err => console.error('Erreur:', err));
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
        const elemDateExp = document.getElementById('date-expiration');
        if(elemDateExp) elemDateExp.textContent = dateExp.toLocaleDateString('fr-FR');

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

// Initialiser au chargement, uniquement si on est sur une page
// qui contient réellement les éléments de licence (donc utilisateur
// authentifié / views/main.php inclus). Évite les appels fetch inutiles
// et le crash sur views/authentification.php.
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('date-expiration')) {
        window.licenceManager = new LicenceManager();
    }
});