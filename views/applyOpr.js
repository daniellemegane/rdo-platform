if(document.getElementById("name-entreprise")!=null){

    /*
        fonctionnalité "lignes tarifaires"
    */
    const allChap=Array.from(document.querySelectorAll(".show-tarif table>tbody>tr"))
    const allChapCritere=Array.from(document.querySelectorAll(".show-tarif table>tbody>tr"))

    let currentChap=allChap

    let tarifIsSort=false
    let tarifIsFilter=false
    let isSearch=false

    let tbody=document.getElementById("tbody")
    let filter=document.getElementById("chap-tarif")

    // Mode de recherche
    let spanModeS=document.querySelector("#type-search>span")
    let modeS
    function modeSearch(e){
        modeS=spanModeS.innerText=e.target.innerText
    }
    document.querySelector("#type-search>ul>label").click()

    // Faire une recherche sur les lignes tarifaires
    let forSearch=document.getElementById("search-tarif")
    let btnSearchTarif=document.getElementById("btn-search-tarif")

    let alertEmptyTarif=document.querySelector(".content-list>.alert-classic")
    // console.log(alertEmptyTarif)

    forSearch.addEventListener("input", searchTarif)
    btnSearchTarif.addEventListener("click", searchTarif)

    function searchTarif(){

        let valForSearch=delChar(forSearch.value)
        if(valForSearch!=""){

            if(tarifIsFilter && !isSearch){
                currentChap=Array.from(document.querySelectorAll(".show-tarif table>tbody>tr"))
                isSearch=true
            }else{
                currentChap=allChap
            }

            let resSearchTarif=[]
            if(modeS=="Code HS"){
                resSearchTarif=currentChap.filter(
                    ligne => {
                        if(delChar(ligne.children[0].innerText).match(valForSearch)!=null){
                            return ligne
                        }
                    }
                )
            }else if(modeS=="Mot clé"){
                resSearchTarif=currentChap.filter(
                    ligne => {
                        if(delChar(ligne.children[1].innerText).match(valForSearch)!=null){
                            return ligne
                        }
                    }
                )
            }

            tbody.innerHTML=""
            for (let i=0; i<resSearchTarif.length; i++){     
                tbody.append(resSearchTarif[i])
            }
            (resSearchTarif.length==0)? showAlertEmpty("initial") : showAlertEmpty("none")
                
        }else{
            if(!tarifIsFilter){currentChap=allChap}
            for (let i=0; i<currentChap.length; i++){     
                tbody.append(currentChap[i])
            }
            (currentChap.length==0)? showAlertEmpty("initial") : showAlertEmpty("none")
        }
    }
    searchTarif()

    function showAlertEmpty(display){
        alertEmptyTarif.style.display=display
    }
    

    function delChar(char){
        var newChar=""
        for(var i=0; i<char.length; i++){
            newChar+= (char[i]!=".") ? char[i] : ""
        }
        return newChar
    }
    

    // Filtrer les lignes tarifaires
    function filtreTarif(){
        currentChap=Array.from(document.querySelectorAll(".show-tarif table>tbody>tr"))
        var valChapTarif=filter.value

        tbody.innerHTML=""
        if(valChapTarif!=""){
            
            var chapFilted=currentChap.filter(ligne => ligne.classList.contains(`chapitre${valChapTarif}`))

            for (let i=0; i<chapFilted.length; i++){     
                tbody.append(chapFilted[i])
            }
            (chapFilted.length==0)? showAlertEmpty("initial") : showAlertEmpty("none")

            tarifIsFilter=true
        }else{
            for (let i=0; i<allChap.length; i++){     
                tbody.append(allChap[i])
            }
            (allChap.length==0)? showAlertEmpty("initial") : showAlertEmpty("none")

            tarifIsFilter=false
        }

        isSearch=false
        
    }


    // Trier les lignes tarifaires
    function triTarif(byHS, asc){
        currentChap=Array.from(document.querySelectorAll(".show-tarif table>tbody>tr"))

        let chapSorted
        if(byHS){
            if(asc){
                chapSorted=currentChap.sort(
                    (a, b)=>{
                        return a.children[0].innerText.localeCompare(b.children[0].innerText)
                    }
                )
            }else{
                chapSorted=currentChap.sort(
                    (a, b)=>{
                        return b.children[0].innerText.localeCompare(a.children[0].innerText)
                    }
                )
            }
        }else{
            if(asc){
                chapSorted=currentChap.sort(
                    (a, b)=>{
                        return a.children[1].innerText.localeCompare(b.children[1].innerText)
                    }
                )
            }else{
                chapSorted=currentChap.sort(
                    (a, b)=>{
                        return b.children[1].innerText.localeCompare(a.children[1].innerText)
                    }
                )
            }
        }

        for (let i=0; i<chapSorted.length; i++){     
            tbody.append(chapSorted[i])
        }
        (chapSorted.length==0)? showAlertEmpty("initial") : showAlertEmpty("none")
    }

    // Transfert de ligne tarifaire
    let optTranfert=document.getElementById("optTransfert")
    let codeHsTransfert=document.getElementsByClassName("codeHs-transfert")

    for (let i=0; i<codeHsTransfert.length; i++){     
        codeHsTransfert[i].addEventListener("contextmenu", (e)=>{
            e.preventDefault()
            currentCodeHs=codeHsTransfert[i].innerText
            optTranfert.style.left=`${e.clientX - 200}px`
            optTranfert.style.top=`${e.clientY - 100}px`
            optTranfert.style.transform="scale(1)"

            iProduitCritere=i
        })
    }
    
    // Faire disparaitre les options de transfert lorsqu'on clique n'inporte où sur l'App
    let app=document.getElementsByTagName("body")[0]
    app.addEventListener("click", ()=>{
        optTranfert.style.transform="scale(0)"
    })


    // copy
    let codeHsCopied=""
    let currentCodeHs

    function copyCodeHs(){
        codeHsCopied=currentCodeHs
    }

    // to etude de marche (EM)
    function codeHstoEM(){
        codeHsAnalyse.value=currentCodeHs
    }


    // to regle d'origine (RdO)
    function codeHstoRdO(){
        codeHsRdO.value=currentCodeHs
        detectTarifRdO()
    }


    /*
        fonctionnalité "Etude de marché"
    */

    let forAnalyse=document.querySelector("#for-analyse")
    let codeHsAnalyse=document.querySelector("#for-analyse input[name='code-hs']")

    // coller le code hs copié dans EM
    codeHsAnalyse.addEventListener("click", ()=>{
        if(codeHsAnalyse.value==""){
            codeHsAnalyse.value=codeHsCopied
        }
    })

    
    codeHsAnalyse.addEventListener("input", ()=>{
        localStorage.setItem("codeHsAnalyse", codeHsAnalyse.value)
    })
    
    codeHsAnalyse.value=localStorage.getItem("codeHsAnalyse")

    
    let paysAfricains=document.getElementsByTagName("path")

    for(let i=0; i<paysAfricains.length; i++){
        let pays=paysAfricains[i]

        pays.addEventListener("mouseover", (e)=>{
            console.log(pays.dataset.title)
            placeInfobulle(e)
            infobulle.innerText=pays.dataset.title
            infobulle.style.transform="translate(30px, -60px) rotateY(0deg)"
        })

        pays.addEventListener("mouseout", ()=>{
            infobulle.style.transform="translate(0, 0) rotateY(180deg)"
        })

        pays.addEventListener("mousemove", (e)=>{
            placeInfobulle(e)
        })
    }

    function placeInfobulle(event){
        infobulle.style.left=`${event.clientX - 200}px`
        infobulle.style.top=`${event.clientY}px`
    }

    
    function resetAnalyse() {
        for(let i=0; i<paysAfricains.length; i++){
            if(paysAfricains[i].dataset.categorie!="D"){
                paysAfricains[i].dataset.categorie=""
            }
        }
        localStorage.setItem("codeHsAnalyse", "")
    }



    /*
        fonctionnalité "règles d'origine ZLECAf"
    */

    let codeHsRdO=document.getElementById("code-hs-rdo")

    // coller le code hs copié dans RdO
    codeHsRdO.addEventListener("click", ()=>{
        if(codeHsRdO.value==""){
            codeHsRdO.value=codeHsCopied
            detectTarifRdO()
        }
    })

    let ligneRdO=document.querySelector(".show-rdo #list-tarif tbody")
    console.log(ligneRdO)

    let ligneVide=document.querySelector(".show-rdo #list-tarif tbody>tr")

    codeHsRdO.addEventListener("input", ()=>{
        detectTarifRdO()
    })


    let inputBtnRdo=document.getElementsByName("btn-rdo")
    let btnRdo=document.querySelectorAll(".show-rdo>#btn-rdo>.btn-rdo")
    let criteresRdo=[0, 0, 0, 0]

    let alertCriteres=document.querySelector("#apply-rdo .alert-classic")
    console.log(alertCriteres)

    // Texte de la règle (regle_tarif) du produit actuellement sélectionné
    let regleTarifCourante=""
    let regleTexteVA=document.querySelector(".va-regle-texte")
    let inputExwVA=document.getElementById("exw-va")
    let deviseVA=document.getElementById("devise-va")
    let resultatVA=document.getElementById("resultat-va")

    let regleTexteTMNO=document.querySelector(".tmno-regle-texte")
    let inputExwTMNO=document.getElementById("exw-tmno")
    let deviseTMNO=document.getElementById("devise-tmno")
    let resultatTMNO=document.getElementById("resultat-tmno")

    let regleTexteProSpe=document.querySelector(".pro-spe-regle-texte")
    let confirmProSpe=document.getElementById("confirm-pro-spe")
    let resultatProSpe=document.getElementById("resultat-pro-spe")


    /*
        Gestion de la liste dynamique des matières non originaires (VA + TMNO)
        et de la devise, communes aux deux critères.
    */

    // Recopie la devise choisie dans les libellés "Total des matières..." affichés
    function synchroniserDevise(prefix){
        const select = prefix=="va" ? deviseVA : deviseTMNO
        if(!select) return
        document.querySelectorAll(`.devise-affiche[data-cible="${prefix}"]`).forEach(span=>{
            span.innerText = select.value
        })
    }
    if(deviseVA) deviseVA.addEventListener("change", ()=>synchroniserDevise("va"))
    if(deviseTMNO) deviseTMNO.addEventListener("change", ()=>synchroniserDevise("tmno"))

    // Additionne le prix de toutes les matières saisies pour un critère donné
    // et met à jour l'affichage du total
    function recalculerTotalMatieres(prefix){
        const lignes=document.querySelectorAll(`#matieres-rows-${prefix} .matiere-prix`)
        let total=0
        lignes.forEach(champ=>{
            const val=parseFloat(champ.value)
            if(!isNaN(val) && val>0) total+=val
        })
        const affichage=document.getElementById(`total-vnom-${prefix}`)
        if(affichage) affichage.innerText=total.toFixed(2)
        return total
    }

    // Ajoute une ligne "nom de la matière + prix" dans la liste du critère concerné
    function ajouterMatiere(prefix){
        const conteneur=document.getElementById(`matieres-rows-${prefix}`)
        if(!conteneur) return

        const ligne=document.createElement("div")
        ligne.className="matiere-row"
        ligne.innerHTML=`
            <input type="text" class="matiere-nom" placeholder="Nom de la matière (ex: Turbine)">
            <input type="number" class="matiere-prix" min="0" step="0.01" placeholder="Prix">
            <button type="button" class="btn-suppr-matiere" title="Supprimer cette matière">✕</button>
        `

        ligne.querySelector(".matiere-prix").addEventListener("input", ()=>recalculerTotalMatieres(prefix))
        ligne.querySelector(".btn-suppr-matiere").addEventListener("click", ()=>{
            ligne.remove()
            recalculerTotalMatieres(prefix)
        })

        conteneur.append(ligne)
    }

    // Vide la liste des matières d'un critère et repart avec une seule ligne vide
    function reinitialiserMatieres(prefix){
        const conteneur=document.getElementById(`matieres-rows-${prefix}`)
        if(!conteneur) return
        conteneur.innerHTML=""
        ajouterMatiere(prefix)
        recalculerTotalMatieres(prefix)
    }

    // détecter quand est ce que le code HS existe reellement
    function detectTarifRdO(){
        let validCodeHs=false
        let ligneTrouvee=null

        // faire apparaitre les details de ligne
        for (let i=0; i<allChap.length; i++){     
            var ligne=allChap[i]
            let valCodeHsRdO=delChar(codeHsRdO.value)

            ligneRdO.innerHTML=""

            if(valCodeHsRdO.localeCompare(delChar(ligne.children[0].innerText))==0){
                ligneRdO.append(ligne)
                criteresRdo=[
                    ligne.dataset.procedeSpecifique,
                    ligne.dataset.changementPosition,
                    ligne.dataset.valeurAjoute,
                    ligne.dataset.teneurMatiereNo
                ]
                ligneTrouvee=ligne
                validCodeHs=true
                break
            }else{
                criteresRdo=[0, 0, 0, 0]
                ligneRdO.append(ligneVide)
            }
        }

        // Met à jour le texte de la règle affiché pour les critères "Valeur ajoutée"
        // et "Teneur en matière non originaire", et réinitialise leurs formulaires/résultats,
        // car ils correspondent au produit précédent
        regleTarifCourante = validCodeHs ? ligneTrouvee.children[2].innerText : ""

        const texteRegleAffiche = regleTarifCourante!=""
            ? regleTarifCourante
            : "Sélectionnez un produit pour voir la règle applicable."

        if(regleTexteVA) regleTexteVA.innerText = texteRegleAffiche
        if(inputExwVA) inputExwVA.value=""
        reinitialiserMatieres("va")
        if(resultatVA){
            resultatVA.innerText=""
            resultatVA.className="resultat-critere"
        }

        if(regleTexteTMNO) regleTexteTMNO.innerText = texteRegleAffiche
        if(inputExwTMNO) inputExwTMNO.value=""
        reinitialiserMatieres("tmno")
        if(resultatTMNO){
            resultatTMNO.innerText=""
            resultatTMNO.className="resultat-critere"
        }

        if(regleTexteProSpe) regleTexteProSpe.innerText = texteRegleAffiche
        if(confirmProSpe) confirmProSpe.checked=false
        if(resultatProSpe){
            resultatProSpe.innerText=""
            resultatProSpe.className="resultat-critere"
        }

        // rendre actif les boutons adequats aux critères pouvant être appliqués au produit coorespondant au code HS

        var zerosCriteres=0
        for(let i=0; i<criteresRdo.length; i++){
            inputBtnRdo[i].disabled= (criteresRdo[i]==0)? true : false
            inputBtnRdo[i].checked=false

            if(criteresRdo[i]==0){
                zerosCriteres++
                btnRdo[i].classList.add("false")
                btnRdo[i].classList.remove("true")
            }else{
                btnRdo[i].classList.add("true")
                btnRdo[i].classList.remove("false")
            }
        }

        console.log(zerosCriteres)
        if(codeHsRdO.value!="" && validCodeHs && zerosCriteres==4){
            alertCriteres.innerText="Le produit doit absolument être entièrement obtenu pour être originaire ZLECAf"
        }else{
            alertCriteres.innerText="Veuillez sélectionner un critère à appliquer"
        }

    }

    detectTarifRdO()

    // Application des critères 
    let iProduitCritere=0

    // Application du critère "Changement de position"
    let addChPos=document.getElementById("addChPos")
    let produitsChPos=document.getElementById("produits-ch-pos")
    let emptyProduitsChPos=document.querySelectorAll(".apply-critere #produits-ch-pos>tr")

    let saveProduitsChPos=[]

    function activeAddProduitChPos(){
        addChPos.style.display="flex"
    }

    function addProduitChPos(){
        const produit=allChapCritere[iProduitCritere]
        produit.children[0].classList.add("codehs-ch-pos")
        saveProduitsChPos.push(produit)

        produitsChPos.innerHTML=""
        console.log(saveProduitsChPos)
        for(let i=0; i<saveProduitsChPos.length; i++){
            produitsChPos.append(saveProduitsChPos[i])
        }

        addChPos.style.display="none"
    }

    
    function verifyChPos(e){
        let originaire=true

        n= (e.target.classList.contains("pos"))? 4 : 6
        posTarif=delChar(codeHsRdO.value).slice(0, n)
        console.log(posTarif)
        
        var produitsAdded=document.getElementsByClassName("codehs-ch-pos")
        for(let i=0; i<produitsAdded.length; i++){
            if(delChar(produitsAdded[i].innerText).slice(0, n)==posTarif){
                originaire=false
                alert("Le produit n'est pas originaire ZLECAf")
                break
            }
        }
        if(originaire){
            alert("Le produit est d'origine ZLECAf")
        }
    }


    /*
        Application du critère "Valeur ajoutée"
    */

    // Cherche un pourcentage dans le texte de la règle (ex: "40 %") et essaie
    // de déterminer s'il s'agit d'un seuil minimal ("doit dépasser X%") ou
    // maximal ("ne doit pas excéder X%"), car dans les données réelles ce
    // n'est pas toujours formulé de façon homogène.
    function analyserRegle(texte){
        if(!texte) return null

        const matchPct=texte.match(/(\d{1,3}(?:[.,]\d+)?)\s*%/)
        if(!matchPct) return null

        const seuil=parseFloat(matchPct[1].replace(",", "."))
        const texteNorm=texte.toLowerCase()

        let sens=null
        if(/(ne\s+d[ée]passe(nt)?\s*pas|n[’']exc[èe]de(nt)?\s*pas|ne\s+doit(vent)?\s*pas\s+exc[ée]der|maximum|maximal)/.test(texteNorm)){
            sens="max"
        }else if(/(d[ée]passe|sup[ée]rieur|au\s+moins|minimum|minimal)/.test(texteNorm)){
            sens="min"
        }

        return {seuil, sens}
    }

    function calculerValeurAjoutee(e){
        e.preventDefault()

        const exw=parseFloat(inputExwVA.value)
        const vnom=recalculerTotalMatieres("va")
        const devise=deviseVA ? deviseVA.value : ""

        resultatVA.className="resultat-critere"

        if(isNaN(exw) || exw<=0){
            resultatVA.innerText="Veuillez saisir un prix départ usine (EXW) valide."
            resultatVA.classList.add("erreur")
            return
        }
        if(vnom<=0){
            resultatVA.innerText="Veuillez ajouter au moins une matière non originaire avec son prix."
            resultatVA.classList.add("erreur")
            return
        }
        if(vnom>exw){
            resultatVA.innerText=`Le total des matières non originaires (${vnom.toFixed(2)} ${devise}) ne peut pas dépasser le prix départ usine (${exw.toFixed(2)} ${devise}).`
            resultatVA.classList.add("erreur")
            return
        }

        const valeurAjoutee=exw-vnom
        const pourcentageVA=(valeurAjoutee/exw)*100

        const regle=analyserRegle(regleTarifCourante)
        let texte=`Total des matières non originaires : ${vnom.toFixed(2)} ${devise} sur un prix départ usine de ${exw.toFixed(2)} ${devise}. `

        if(regle && regle.sens=="min"){
            // Règle du type "la valeur ajoutée doit dépasser X% du prix départ usine"
            const originaire=pourcentageVA>regle.seuil
            texte+=`Valeur ajoutée calculée : ${pourcentageVA.toFixed(2)} % du prix départ usine. `
            texte+=`Seuil requis : dépasser ${regle.seuil} %. `
            texte+= originaire ? "✅ Produit originaire ZLECAf selon ce critère." : "❌ Produit non originaire ZLECAf selon ce critère."
            resultatVA.classList.add(originaire ? "ok" : "non-ok")

        }else if(regle && regle.sens=="max"){
            // Règle du type "la valeur des matières non originaires ne doit pas excéder X%"
            // (porte en réalité sur le VNOM, pas sur la valeur ajoutée elle-même)
            const pourcentageVNOM=(vnom/exw)*100
            const originaire=pourcentageVNOM<=regle.seuil
            texte+=`Valeur des matières non originaires : ${pourcentageVNOM.toFixed(2)} % du prix départ usine. `
            texte+=`Seuil autorisé : ne pas dépasser ${regle.seuil} %. `
            texte+= originaire ? "✅ Produit originaire ZLECAf selon ce critère." : "❌ Produit non originaire ZLECAf selon ce critère."
            resultatVA.classList.add(originaire ? "ok" : "non-ok")

        }else{
            // Seuil non détecté automatiquement : on affiche le résultat brut
            // et on laisse l'utilisateur comparer au texte de la règle affiché plus haut
            texte+=`Valeur ajoutée calculée : ${pourcentageVA.toFixed(2)} % du prix départ usine. `
            texte+="Comparez ce résultat au texte de la règle affiché ci-dessus (seuil non détecté automatiquement)."
        }

        resultatVA.innerText=texte
    }


    /*
        Application du critère "Teneur en matière non originaire"
    */

    function calculerTeneurMatiereNo(e){
        e.preventDefault()

        const exw=parseFloat(inputExwTMNO.value)
        const vnom=recalculerTotalMatieres("tmno")
        const devise=deviseTMNO ? deviseTMNO.value : ""

        resultatTMNO.className="resultat-critere"

        if(isNaN(exw) || exw<=0){
            resultatTMNO.innerText="Veuillez saisir un prix départ usine (EXW) valide."
            resultatTMNO.classList.add("erreur")
            return
        }
        if(vnom<=0){
            resultatTMNO.innerText="Veuillez ajouter au moins une matière non originaire avec son prix."
            resultatTMNO.classList.add("erreur")
            return
        }
        if(vnom>exw){
            resultatTMNO.innerText=`Le total des matières non originaires (${vnom.toFixed(2)} ${devise}) ne peut pas dépasser le prix départ usine (${exw.toFixed(2)} ${devise}).`
            resultatTMNO.classList.add("erreur")
            return
        }

        const pourcentageVNOM=(vnom/exw)*100
        const regle=analyserRegle(regleTarifCourante)
        let texte=`Total des matières non originaires : ${vnom.toFixed(2)} ${devise} sur un prix départ usine de ${exw.toFixed(2)} ${devise}. `

        if(regle && regle.sens=="max"){
            // Règle du type "la valeur des matières non originaires ne doit pas excéder X%"
            const originaire=pourcentageVNOM<=regle.seuil
            texte+=`Valeur des matières non originaires : ${pourcentageVNOM.toFixed(2)} % du prix départ usine. `
            texte+=`Seuil autorisé : ne pas dépasser ${regle.seuil} %. `
            texte+= originaire ? "✅ Produit originaire ZLECAf selon ce critère." : "❌ Produit non originaire ZLECAf selon ce critère."
            resultatTMNO.classList.add(originaire ? "ok" : "non-ok")

        }else if(regle && regle.sens=="min"){
            // Règle formulée en termes de valeur d'origine locale minimale
            // (ex: "la valeur ajoutée locale doit dépasser X%")
            const pourcentageLocal=100-pourcentageVNOM
            const originaire=pourcentageLocal>regle.seuil
            texte+=`Valeur d'origine locale : ${pourcentageLocal.toFixed(2)} % du prix départ usine. `
            texte+=`Seuil requis : dépasser ${regle.seuil} %. `
            texte+= originaire ? "✅ Produit originaire ZLECAf selon ce critère." : "❌ Produit non originaire ZLECAf selon ce critère."
            resultatTMNO.classList.add(originaire ? "ok" : "non-ok")

        }else{
            // Seuil non détecté automatiquement : on affiche le résultat brut
            texte=`Valeur des matières non originaires : ${pourcentageVNOM.toFixed(2)} % du prix départ usine. `
            texte+="Comparez ce résultat au texte de la règle affiché ci-dessus (seuil non détecté automatiquement)."
        }

        resultatTMNO.innerText=texte
    }


    /*
        Application du critère "Procédé spécifique"
    */

    function verifierProcedeSpecifique(e){
        e.preventDefault()

        resultatProSpe.className="resultat-critere"

        if(regleTarifCourante==""){
            resultatProSpe.innerText="Veuillez d'abord saisir un code HS valide."
            resultatProSpe.classList.add("erreur")
            return
        }

        let texte

        if(confirmProSpe.checked){
            texte="✅ Produit originaire ZLECAf selon ce critère (procédé/transformation requis appliqué)."
            resultatProSpe.classList.add("ok")
        }else{
            texte="❌ Produit non originaire ZLECAf selon ce critère (procédé/transformation requis non attesté)."
            resultatProSpe.classList.add("non-ok")
        }

        resultatProSpe.innerText=texte
    }

}