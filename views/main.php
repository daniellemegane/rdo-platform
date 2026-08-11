<input type="checkbox" name="btn-apropos-compte" id="btn-apropos-compte" class="furtif">

<input type="radio" name="option-compte" id="btn-profil" class="furtif">
<input type="radio" name="option-compte" id="btn-dashboard" class="furtif">
<input type="radio" name="option-compte" id="btn-parametre" class="furtif">
<input type="radio" name="option-compte" id="btn-admin" class="furtif">
<input type="radio" name="option-compte" id="btn-retour" class="furtif">

<input type="radio" name="btn-opr" id="btn-tarif" class="furtif">
<input type="radio" name="btn-opr" id="btn-marche" class="furtif">
<input type="radio" name="btn-opr" id="btn-rdo" class="furtif">

<header>
    <img src="images/logoITP.png" alt="Logo de ITP">
    <div id="name-entreprise">
        <h3><?= $_SESSION["nom_entreprise"] ?></h3>
        <img src="images/entreprise.png" alt="">
    </div>
    <label for="btn-apropos-compte" id="apropos-compte" title="Gérez votre espace">
        <?= substr($_SESSION["nom"], 0, 1) ?>
        <ul id="infos-compte">
            <label for="btn-profil" title="Accédez à vos informations de compte">
                Profil
                <img src="images/profil.webp" alt="">
            </label>
                <label for="btn-dashboard" title="Retrouvez vos travaux">
                Dashboard
                <img src="images/dashboard2.webp" alt="">
            </label>
            <label for="btn-parametre" title="Configurez votre session">
                Parametres
                <img src="images/setting.webp" alt="">
            </label>
            <?php if($_SESSION["id_entreprise"]==1){ ?>
                <label for="btn-admin" title="Administrez les entreprises utilisatrices">
                    Administration
                    <img src="images/admin.webp" alt="">
                </label>
            <?php } ?>
            <label for="" title="Fermez votre session">
                <a href=".?disconnect=true">
                    Se deconnecter
                    <img src="images/deconnexion.webp" alt="">
                </a>
            </label>
        </ul>
    </label>
</header>

<main>

    <div id="opr">
        <div>
            <label class="btn-tarif" for="btn-tarif">
                <img src="images/tarif1.png" alt="">
                Lignes tarifaires
            </label>

            <label class="btn-marche" for="btn-marche">
                <img src="images/marche2.webp" alt="">
                Etude de marché
            </label>

            <label class="btn-rdo" for="btn-rdo">
                <img src="images/origine1.png" alt="">
                Règles d'origines ZLECAf
            </label>
        </div>

        <div id="space-select">
            <div id="select"></div>
        </div>

        <span id="app-version">
            Version 1.0.0
        </span>

    </div>

    <div id="apply-opr">
        <div class="apply-opr show-tarif">
            <?php include_once "views/lignes_tarif.php"; ?>
        </div>
        <div class="apply-opr show-rdo">
            <?php include_once "views/regles_origine.php"; ?>
        </div>
        <div class="apply-opr show-marche">
            <?php include_once "views/etude_marche.php"; ?>
        </div>
    </div>


    <!-- boutons de controle des options de gestion parametres-->
    <input type="radio" name="opt-parametre" id="btn-themes" class="furtif" checked>
    <input type="radio" name="opt-parametre" id="btn-langues" class="furtif">
    <input type="radio" name="opt-parametre" id="btn-apropos" class="furtif">
    <input type="radio" name="opt-parametre" id="btn-poconf" class="furtif">

    <!-- les interfaces des options de gestion -->
    <div id="interfaces-gestion">

        <!-- interface profil -->
        <div class="interface-gestion profil">
            <h3>Profil</h3>

            <div class="containt">
                <div id="avatar">
                    <?= substr($_SESSION["nom"], 0, 1) ?>
                </div>
                <div id="btn-avatar">
                    <button class="classic-btn">Choisir une couleur</button>
                    <button class="classic-btn">Définir une photo de profil</button>
                </div>

                <fieldset>
                    <legend>Infos compte</legend>
                    <form action="">

                        <div class="champ">
                            <input type="text" id="nom-entreprise" name="nom-entreprise" required>
                            <label for="nom-entreprise">Nom de L'entreprise</label>
                        </div>

                        <div class="champ">
                            <select id="secteur-activite" name="secteur-activite"  required>
                                <option value=""></option>
                                <option value="commerce international">Commerce Internationnal</option>
                                <option value="economie">Economie</option>
                            </select>
                            <label for="secteur-activite">Secteur d'activité</label>
                        </div>

                        <div class="champ">
                            <input type="text" id="localisation" name="localisation" placeholder="Pays - Ville - Quartier" required>
                            <label for="localisation">Localisation</label>
                        </div>

                        <div class="champ">
                            <input type="email" id="email" name="email" required>
                            <label for="email">Adresse email</label>
                        </div>

                        <div class="champ">
                            <input type="text" id="nom-user" name="nom-user" required>
                            <label for="nom-user">Votre nom</label>
                        </div>

                        <div class="champ">
                            <input type="password" id="pwd" name="pwd" required>
                            <label for="pwd">Mot de passe</label>
                        </div>

                        <div class="btn">
                            <input type="reset" value="reinitialiser" class="classic-btn">
                            <input type="submit" value="Modifier" name="modify-profil" class="classic-btn">
                        </div>
                    </form>
                </fieldset>

                <fieldset id="licence">
                    <legend>Licence</legend>

                    <div id="licence-info">
                        <p>Votre licence expire le : 
                            <span id="date-expiration">12 - 10 - 2026</span>
                        </p>
                        <div id="numero-licence">
                            <div class="seg" id="seg-1"></div>
                            <div class="seg" id="seg-2"></div>
                            <div class="seg" id="seg-3"></div>
                            <div class="seg" id="seg-4"></div>
                            <div class="seg" id="seg-5"></div>
                        </div>
                        <p id="statut-licence" class="statut-active">Statut: Actif</p>
                    </div>

                    <div id="licence-actions">
                        <button class="classic-btn" onclick="genererNouvelleLicence()">Obtenir un autre numéro de licence</button>
                        <button class="classic-btn" onclick="renouvelerLicence()">Renouveler la licence</button>
                        <button class="classic-btn" onclick="afficherDetailsLicence()">Voir les détails</button>
                    </div>

                    <div id="periode-essai" style="display:none;">
                        <p>Vous êtes actuellement en période d'essai</p>
                        <strong id="decompte">00 : 00 : 22</strong>
                        <p>Vous n'avez pas encore acheté la licence de ce logiciel</p>
                        <button class="classic-btn" onclick="acheterLicence()">Acheter la licence maintenant</button>
                    </div>
                </fieldset>
            </div>

        </div>

        <!-- interface dashboard -->
        <div class="interface-gestion dashboard">
            <h3>Dashboard</h3>

            <div class="containt">

            </div>
        </div>

        <!-- interface parametre -->
        <div class="interface-gestion parametre">
            <nav>
                <label for="btn-themes">Thèmes</label>
                <label for="btn-langues">Langues</label>
                <label for="btn-apropos">À propos</label>
                <label for="btn-poconf">Politique de confidentialité</label>
            </nav>

            <div>

                <div class="opt-parametre themes">
                    <div>
                        <input type="radio" name="theme" id="theme-systeme">
                        <label for="theme-systeme">
                            <img src="images/systeme.webp" alt="">
                            Système (par défaut)
                        </label>
                    </div>
                    <div>
                        <input type="radio" name="theme" id="theme-clair">
                        <label for="theme-clair">
                            <img src="images/clair1.png" alt="">
                            Clair
                        </label>
                    </div>
                    <div>
                        <input type="radio" name="theme" id="theme-sombre">
                        <label for="theme-sombre">
                            <img src="images/sombre2.png" alt="">
                            Sombre
                        </label>
                    </div>
                </div>

                <div class="opt-parametre langues">

                    <div class="elfsight-app-0f60c974-7507-4760-8295-b2199b651910" data-elfsight-app-lazy></div>

                    <div>
                        <input type="radio" name="langue" id="langue-francais" class="langue">
                        <label for="langue-francais">
                            <img src="images/francais.png" alt="">
                            Français
                        </label>
                    </div>
                    <div>
                        <input type="radio" name="langue" id="langue-anglais" class="langue">
                        <label for="langue-anglais">
                            <img src="images/anglais.png" alt="">
                            Anglais
                        </label>
                    </div>
                    <div>
                        <input type="radio" name="langue" id="langue-espagnol" class="langue">
                        <label for="langue-espagnol">
                            <img src="images/espagnol.png" alt="">
                            Espagnol
                        </label>
                    </div>
                    <div>
                        <input type="radio" name="langue" id="langue-portugais" class="langue">
                        <label for="langue-portugais">
                            <img src="images/portugais.png" alt="">
                            Portugais
                        </label>
                    </div>
                    <div>
                        <input type="radio" name="langue" id="langue-arabe" class="langue">
                        <label for="langue-arabe">
                            <img src="images/arabe.svg" alt="">
                            Arabe
                        </label>
                    </div>

                </div>

                <div class="opt-parametre apropos">

                </div>

                <div class="opt-parametre poconf">

                </div>

            </div>
        </div>

        <!-- interface administration -->
        <div class="interface-gestion admin">
            <h3>Administration</h3>

            <div class="containt">

            </div>
        </div>

        <!-- Bouton de retour a l'interace principale -->
        <label for="btn-retour" id="retour">
            <img src="images/retour.webp" alt="">
            Retour
        </label>

    </div>

</main>
