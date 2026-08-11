<form action="">
    <div class="champ ch">
        <input type="text" placeholder="Identifier le produit" id="code-hs-rdo" required>
        <label for="">Code HS</label>
    </div>
</form>

<table id="list-tarif">
    <thead>
        <tr>
            <th>Code HS</th>
            <th>Description</th>
            <th>Règles</th>
        </tr>
    </thead>
    <tbody>
        <tr data-procede-specifique="0" data-changement-position="0" data-valeur-ajoute="0" data-teneur-matiere-no="0">
            <td>----------</td>
            <td>----------</td>
            <td>----------</td>
        </tr>
    </tbody>
</table>

<input type="radio" name="btn-rdo" id="btn-pro-spe" class="furtif">
<input type="radio" name="btn-rdo" id="btn-ch-pos" class="furtif">
<input type="radio" name="btn-rdo" id="btn-va" class="furtif">
<input type="radio" name="btn-rdo" id="btn-tmno" class="furtif">
<input type="radio" name="btn-rdo" id="btn-croix-criteres" class="furtif">

<div id="btn-rdo">
    <label for="btn-pro-spe" class="btn-rdo pro-spe false">Procédé spécifique</label>
    <label for="btn-ch-pos" class="btn-rdo ch-pos false">Changement de position</label>
    <label for="btn-va" class="btn-rdo va false">Valeur ajouté</label>
    <label for="btn-tmno" class="btn-rdo tmno false">Teneur en matière non originaire</label>
</div>


<input type="checkbox" name="btn-redim-apply-rdo" id="btn-redim-apply-rdo" class="furtif">

<div id="apply-rdo">
    <p class="alert-classic">Veuillez sélectionner un critère à appliquer</p>

    <!-- Les interfaces des critères -->
    <div class="apply-critere pro-spe">
        <h3>Procédé spécifique</h3>

        <p class="regle-texte pro-spe-regle-texte">Sélectionnez un produit pour voir la règle applicable.</p>

        <div class="champ ch confirm-pro-spe">
            <input type="checkbox" id="confirm-pro-spe">
            <label for="confirm-pro-spe">J'atteste que ce procédé/cette transformation a bien été appliqué(e) aux matières non originaires utilisées dans la fabrication de ce produit.</label>
        </div>

        <button class="classic-btn" onclick="verifierProcedeSpecifique(event)">Vérifier</button>

        <p id="resultat-pro-spe" class="resultat-critere"></p>
    </div>
    <div class="apply-critere ch-pos">
        <h3>Changement de position</h3>
        
        <label for="btn-tarif" class="classic-btn" onclick="activeAddProduitChPos()">
            Ajouter un produit
        </label>

        <table id="produits-ch-pos">
            <tr>
                <td class="codehs-ch-pos"></td>
                <td></td>
                <td></td>
            </tr>
            <tr class="load-critere">
                <td class="codehs-ch-pos"></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td class="codehs-ch-pos"></td>
                <td></td>
                <td></td>
            </tr>
        </table>

        <div class="verify-rdo">
            <button class="classic-btn pos" onclick="verifyChPos(event)">Vérifier la position</button>
            <button class="classic-btn sous-pos" onclick="verifyChPos(event)">Vérifier la sous position</button>
        </div>
    </div>
    <div class="apply-critere va">
        <h3>Valeur ajouté</h3>

        <p class="regle-texte va-regle-texte">Sélectionnez un produit pour voir la règle applicable.</p>

        <form onsubmit="return false;">
            <div class="champ ch">
                <select id="devise-va">
                    <option value="XAF">Franc CFA - CEMAC (XAF)</option>
                    <option value="XOF">Franc CFA - UEMOA (XOF)</option>
                    <option value="USD">Dollar américain (USD)</option>
                    <option value="EUR">Euro (EUR)</option>
                    <option value="GHS">Cedi ghanéen (GHS)</option>
                    <option value="NGN">Naira nigérian (NGN)</option>
                </select>
                <label for="devise-va">Devise</label>
            </div>

            <div class="champ ch">
                <input type="number" id="exw-va" min="0" step="0.01" placeholder="Prix départ usine (EXW)">
                <label for="exw-va">Prix départ usine (EXW)</label>
            </div>

            <fieldset class="liste-matieres">
                <legend>Matières non originaires utilisées</legend>

                <div class="matieres-rows" id="matieres-rows-va"></div>

                <button type="button" class="btn-ajouter-matiere" onclick="ajouterMatiere('va')">+ Ajouter une matière</button>

                <p class="total-matieres">
                    Total des matières non originaires :
                    <span id="total-vnom-va">0.00</span>
                    <span class="devise-affiche" data-cible="va">XAF</span>
                </p>
            </fieldset>
        </form>

        <button class="classic-btn" onclick="calculerValeurAjoutee(event)">Vérifier</button>

        <p id="resultat-va" class="resultat-critere"></p>
    </div>
    <div class="apply-critere tmno">
        <h3>Teneur en matière non originaire</h3>

        <p class="regle-texte tmno-regle-texte">Sélectionnez un produit pour voir la règle applicable.</p>

        <form onsubmit="return false;">
            <div class="champ ch">
                <select id="devise-tmno">
                    <option value="XAF">Franc CFA - CEMAC (XAF)</option>
                    <option value="XOF">Franc CFA - UEMOA (XOF)</option>
                    <option value="USD">Dollar américain (USD)</option>
                    <option value="EUR">Euro (EUR)</option>
                    <option value="GHS">Cedi ghanéen (GHS)</option>
                    <option value="NGN">Naira nigérian (NGN)</option>
                </select>
                <label for="devise-tmno">Devise</label>
            </div>

            <div class="champ ch">
                <input type="number" id="exw-tmno" min="0" step="0.01" placeholder="Prix départ usine (EXW)">
                <label for="exw-tmno">Prix départ usine (EXW)</label>
            </div>

            <fieldset class="liste-matieres">
                <legend>Matières non originaires utilisées</legend>

                <div class="matieres-rows" id="matieres-rows-tmno"></div>

                <button type="button" class="btn-ajouter-matiere" onclick="ajouterMatiere('tmno')">+ Ajouter une matière</button>

                <p class="total-matieres">
                    Total des matières non originaires :
                    <span id="total-vnom-tmno">0.00</span>
                    <span class="devise-affiche" data-cible="tmno">XAF</span>
                </p>
            </fieldset>
        </form>

        <button class="classic-btn" onclick="calculerTeneurMatiereNo(event)">Vérifier</button>

        <p id="resultat-tmno" class="resultat-critere"></p>
    </div>

    <!-- Redimensionner "apply-rdo" -->
    <label for="btn-redim-apply-rdo" id="redim">
        <!-- <img src="images/reduire.webp" alt="">
        <img src="images/agrandir.webp" alt=""> -->
        <img src="images/redimensionner.png" alt="">
    </label>

    <!-- Fermer les interfaces de critères -->
    <label for="btn-croix-criteres" class="croix">
        <div class="diago1"></div>
        <div class="diago2"></div>
    </label>

</div>