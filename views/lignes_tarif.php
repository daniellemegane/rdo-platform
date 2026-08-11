<input type="checkbox" name="btn-tri" id="btn-tri" class="furtif">
<input type="checkbox" name="btn-filtre" id="btn-filtre" class="furtif">

<div id="head-tarif">
    <div id="gestion-search">
        <button id="type-search">
            <span id="mode-search"></span>
            <ul>
                <label onclick="modeSearch(event)">Code HS</label>
                <label onclick="modeSearch(event)">Mot clé</label>
            </ul>
        </button>
        <input type="text" name="search-tarif" id="search-tarif" placeholder="Rechercher une ligne tarifaire">
        <button id="btn-search-tarif">Chercher</button>
    </div>
    
    <div id="tri-filtre-tarif">

        <label for="btn-tri" class="control trie-tarif">
            Tri
            <img src="images/plus.png" alt="">
            <ul>
                <label onclick="triTarif(true, true)">Croissant (code HS)</label>
                <label onclick="triTarif(true, false)">Décroissant (code HS)</label>
                <label onclick="triTarif(false, true)">A à Z (description)</label>
                <label onclick="triTarif(false, false)">Z à A (description)</label>
            </ul>
        </label>

        <label for="btn-filtre" class="control filtre-tarif">
            <img src="images/plus1.png" alt="">
            Filtre
            <ul>
                <label>Chapitre N°</label>
                <input type="number" min="1" max="97" name="chap-tarif" id="chap-tarif">
                <button onclick="filtreTarif()">OK</button>
            </ul>
        </label>

    </div>
</div>


<div class="content-list">
    <table id="list-tarif">

        <thead>
            <tr>
                <th>Code HS</th>
                <th>Description</th>
                <th>Règles</th>
            </tr>
        </thead>
            
        <tbody id="tbody">
            
            <?php

                $table="tarif";

                $req=$bdd->prepare("SELECT * FROM $table");
                $req->execute();

                foreach ($req as $line) {

            ?>

                <tr class="<?= ($line["code_hs_tarif"][0]=="0") ? "chapitre".$line["code_hs_tarif"][1] : "chapitre".substr($line["code_hs_tarif"], 0, 2) ?>" data-procede-specifique="<?= $line["procede_specifique_tarif"] ?>" data-changement-position="<?= $line["changement_position_tarif"] ?>" data-valeur-ajoute="<?= $line["valeur_ajoute_tarif"] ?>" data-teneur-matiere-no="<?= $line["teneur_matiere_no_tarif"] ?>">

                    <td class="codeHs-transfert"><?= $line["code_hs_tarif"] ?></td>
                    <td><?= $line["description_tarif"] ?></td>
                    <td><?= $line["regle_tarif"] ?></td>

                </tr>

            <?php } ?>

            <!-- transfert de tarif -->
            <div id="optTransfert">
                <label for="" onclick="copyCodeHs()">
                    <img src="images/copy.webp" alt="">
                </label>
                <label for="" onclick="codeHstoEM()">
                    <img src="images/transfertEM.png" alt="">
                </label>
                <label for="" onclick="codeHstoRdO()">
                    <img src="images/transfertRdO.png" alt="">
                </label>

                <label for="btn-rdo" id="addChPos" class="facultatif" onclick="addProduitChPos()">
                    <img src="" alt="">
                </label>

            </div>
            
        </tbody>

    </table>

    <p class="alert-classic" style="margin-block: auto;">Aucune ligne tarifaire trouvée</p>

</div>

