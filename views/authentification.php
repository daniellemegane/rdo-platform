<!-- Les boutons de controle -->
<input type="checkbox" name="po-conf" id="btn-po-conf" class="furtif">

<input type="checkbox" name="btn-toggle-form" id="btn-toggle-form" class="furtif">

<main id="interface-authentification">
    <div class="left">

        <header>
            <img src="images/logoITP.png" alt="">
            <h3></h3>
            <label for="btn-toggle-form"></label>
        </header>

        <!-- <img src="images/bg-reg-log3.png" id="bg"> -->

        <form action="." method="post" class="authentification register">
            <div class="champ">
                <div class="ico-champ">
                    <img src="images/entreprise1.png" alt="">
                </div>
                <input type="text" id="nom-entreprise" name="nom-entreprise" required>
                <label for="nom-entreprise">Nom de L'entreprise</label>
                <div class="etat-champ">
                    <span class="valid">✔</span>
                    <span class="unvalid">❌</span>
                </div>
            </div>

            <div class="champ">
                <div class="ico-champ">
                    <img src="images/activite1.png" alt="">
                </div>
                <select id="secteur-activite" name="secteur-activite"  required>
                    <option value=""></option>
                    <option value="commerce international">Commerce Internationnal</option>
                    <option value="economie">Economie</option>
                </select>
                <label for="secteur-activite">Secteur d'activité</label>
                <div class="etat-champ">
                    <span class="valid">✔</span>
                    <span class="unvalid">❌</span>
                </div>
            </div>

            <div class="champ">
                <div class="ico-champ">
                    <img src="images/localisation.png" alt="">
                </div>
                <input type="text" id="localisation" name="localisation" placeholder="Pays - Ville - Quartier" required>
                <label for="localisation">Localisation</label>
                <div class="etat-champ">
                    <span class="valid">✔</span>
                    <span class="unvalid">❌</span>
                </div>
            </div>

            <div class="champ">
                <div class="ico-champ">
                    <img src="images/email.png" alt="">
                </div>
                <input type="email" id="email" name="email" required>
                <label for="email">Adresse email</label>
                <div class="etat-champ">
                    <span class="valid">✔</span>
                    <span class="unvalid">❌</span>
                </div>
            </div>

            <div class="champ">
                <div class="ico-champ">
                    <img src="images/user.webp" alt="">
                </div>
                <input type="text" id="nom-user" name="nom-user" required>
                <label for="nom-user">Votre nom</label>
                <div class="etat-champ">
                    <span class="valid">✔</span>
                    <span class="unvalid">❌</span>
                </div>
            </div>

            <div class="champ">
                <div class="ico-champ">
                    <img src="images/pwd.png" alt="">
                </div>
                <input type="password" id="pwd" name="pwd" required>
                <label for="pwd">Mot de passe</label>
                <div class="etat-champ">
                    <span class="valid">✔</span>
                    <span class="unvalid">❌</span>
                </div>
            </div>

            <div class="champ">
                <div class="ico-champ">
                    <img src="images/pwd.png" alt="">
                </div>
                <input type="password" id="pwd2" name="pwd2" required>
                <label for="pwd2">Confirmer mot de passe</label>
                <div class="etat-champ">
                    <span class="valid">✔</span>
                    <span class="unvalid">❌</span>
                </div>
            </div>

            <div class="btn">
                <input type="reset" value="Effacer" class="classic-btn">
                <input type="submit" value="Valider" name="register" class="classic-btn">
            </div>

        </form>

        <form action="." method="post" class="authentification login">
            
            <div class="champ">
                <div class="ico-champ">
                    <img src="images/email.png" alt="">
                </div>
                <input type="email" id="logemail" name="email" required>
                <label for="logemail">Adresse email</label>
                <div class="etat-champ">
                    <span class="valid">✔</span>
                    <span class="unvalid">❌</span>
                </div>
            </div>

            <div class="champ">
                <div class="ico-champ">
                    <img src="images/pwd.png" alt="">
                </div>
                <input type="password" id="logpwd" name="pwd" required>
                <label for="logpwd">Mot de passe</label>
                <div class="etat-champ">
                    <span class="valid">✔</span>
                    <span class="unvalid">❌</span>
                </div>
            </div>

            <div class="btn">
                <input type="reset" value="Effacer" class="classic-btn">
                <input type="submit" value="Se connecter" name="login" class="classic-btn">
            </div>

        </form>

    </div>
    <div class="right">
        <div id="img-authentif">
            <div id="slider">
                <img src="images/bg-auth-1.webp" alt="" class="slide">
                <img src="images/bg-auth-2.png" alt="" class="slide">
                <img src="images/bg-auth-3.jpg" alt="" class="slide">
            </div>
            <div id="citation">
                <span>"</span>
                <p>Votre facilitateur à l'international</p>
            </div>
        </div>
        <div id="po-conf">
            <label for="btn-po-conf">politique de confidentialite</label>
            <div class="contenu">
                
                <h3>CONDITIONS GÉNÉRALES</h3>

                <p>Les présentes Conditions Générales régissent l’accès et l’utilisation de la plateforme numérique « RdO Platform », développée et gérée par ITP (International Trade Policies). En utilisant cette plateforme, l’Utilisateur accepte sans réserve les termes et conditions énoncés ci-dessous.</p> 

                <p>Toute modification ultérieure des présentes Conditions Générales sera notifiée aux Utilisateurs et entrera en vigueur dès leur publication sur la plateforme.</p>  

                <h4>ARTICLE 1 – IDENTIFICATION ET DÉFINITIONS</h4>

                <h5>1.1 « ITP »</h5>
                <ul>
                    <li>International Trade Policies (ITP), cabinet spécialisé  dans les politiques commerciales internationales, est l’éditeur et le gestionnaire exclusif de la plateforme « RdO Platform ».</li>
                </ul>

                <h5>1.2 « Utilisateur »</h5>
                <ul>
                    <li>Toute entreprise ou organisation disposant d’une licence valide pour accéder à la plateforme « RdO Platform ».</li>
                </ul>

                <h5>1.3 « RdO Platform »</h5>
                <ul>
                    <li>Application logicielle développée par ITP permettant la détermination de l’origine des produits conformément aux règles d’origine (RdO) de la Zone de Libre-Échange Continentale Africaine (ZLECAf).</li>
                </ul>

                <h5>1.4 « Données Personnelles »</h5>
                <ul>
                    <li>Toute information relative à une entreprise ou à un utilisateur autorisé permettant son identification directe ou indirecte (nom, adresse e-mail, coordonnées bancaires, etc.).</li>
                </ul> 

                <h5>1.5 « Licence d’Utilisation »
                Contrat d’accès payant octroyant à une entreprise le droit d’utiliser la plateforme « RdO Platform » pour une durée déterminée.</h5>  

                <h4>ARTICLE 2 – COMMANDES, TARIFS, FACTURATION ET CONDITIONS DE PAIEMENT</h4> 

                <h5>2.1 Commande et Accès</h5>
                L’accès à « RdO Platform » est conditionné à l’achat d’une licence via la plateforme. ITP se réserve le droit de refuser ou de suspendre une commande en cas de :

                <ul>
                    <li>Données incomplètes ou erronées.</li>
                    <li>Suspicion de fraude.</li>
                    <li>Non-paiement d’une licence précédente.</li>
                </ul> 
                    

                <h5>2.2 Tarifs et Paiement </h5>

                <ul>
                    <li>Les prix sont affichés en  Dollars ou en FCFA (Francs CFA) et peuvent être modifiés sans préavis.</li>
                    <li>Le paiement s’effectue par carte bancaire, ou paiement mobile.</li>
                    <li>Aucun remboursement ne sera accordé après activation de la licence, sauf en cas d’erreur technique imputable à ITP.</li>
                </ul>

                <h5>2.3 Facturation</h5>

                <p>Une facture électronique sera envoyée à l’Utilisateur après validation du paiement. </p> 

                <h4>ARTICLE 3 – ACCÈS ET UTILISATION DE LA PLATEFORME</h4>

                <h5>3.1 Création de Compte</h5>
                <ul>
                    <li>L’Utilisateur doit fournir des informations exactes lors de l’inscription.</li>
                    <li>Chaque compte est protégé par un identifiant et un mot de passe strictement personnels.</li>
                </ul>

                <h5>3.2 Restrictions d’Utilisation</h5> 
                Il est interdit de :
                <ul>
                    <li>Copier, modifier ou redistribuer le contenu de la plateforme.</li>
                    <li>Utiliser « RdO Platform » à des fins illégales ou frauduleuses.</li>
                    <li>Partager son accès avec des tiers non autorisés.</li>
                </ul>

                <h5>3.3 Support Technique</h5> 
                Un support utilisateur est disponible via :
                <ul>
                    <li>E-mail: support@rdo-platform.com</li>
                    <li>Chat en direct (jours ouvrables, 9h-17h UTC+1).</li>
                </ul>

                <h4>ARTICLE 4 – TRAITEMENT DES DONNÉES PERSONNELLES</h4> 

                <h5>4.1 Collecte et Utilisation</h5>
                <p>ITP collecte des données pour :</p>
                <ul>
                    <li>Gérer les comptes utilisateurs.</li>
                    <li>Améliorer les services proposés.</li>
                    <li>Assurer la sécurité des transactions.</li>
                </ul>

                <h5>4.2 Confidentialité et Sécurité</h5>
                <ul>
                    <li>Les données ne seront  ni vendues ni partagées  sans consentement explicite.</li>
                    <li>ITP applique des mesures de sécurité conformes aux standards internationaux.</li>
                </ul>

                <h5>4.3 Droits des Utilisateurs</h5>
                L’Utilisateur peut à tout moment :
                <ul>
                    <li>Demander l’accès, la rectification ou la suppression de ses données.</li>
                    <li>S’opposer à leur utilisation pour le marketing.</li>
                </ul>

                <p>(Pour toute demande : privacy@rdo-platform.com)</p> 

                <h4>ARTICLE 5 – DROITS DE PROPRIÉTÉ INTELLECTUELLE</h4> 

                <h5>5.1 Propriété Exclusive</h5>
                <ul>
                    <li>Le code source, le design et les fonctionnalités de « RdO Platform » sont la propriété exclusive d’ITP.</li>
                    <li>Toute reproduction non autorisée est strictement interdite.</li>
                </ul>

                <h5>5.2 Marques et Logos</h5> 
                <li>
                    Les marques « RdO Platform » et « ITP » sont protégées. Leur utilisation nécessite une autorisation écrite.
                </li>  

                <h4>ARTICLE 6 – TRANSFERT DE LICENCE </h4>
                <li>
                    La licence est strictement  personnelle  et ne peut être cédée à un tiers sans accord préalable d’ITP.
                </li>  

                <h4>ARTICLE 7 – SUSPENSION DU COMPTE</h4>
                ITP peut suspendre un compte en cas de :
                <ul>
                    <li>Violation des Conditions Générales.</li>
                    <li>Activité suspecte ou frauduleuse.</li>
                    <li>Non-paiement des frais de licence.</li>
                </ul>

                <h4>ARTICLE 8 – RÉSILIATION POUR CAUSE</h4> 
                ITP se réserve le droit de résilier un accès sans préavis en cas de :
                <ul>
                    <li>Usage abusif de la plateforme.</li>
                    <li>Tentative de piratage ou violation de sécurité.</li>
                </ul>

                <h4>ARTICLE 9 – LIMITATION DE RESPONSABILITÉ</h4>
                <ul>
                    <li>ITP ne garantit pas une disponibilité 24h/24  en raison de maintenance ou problèmes techniques.</li>
                    <li>La plateforme est fournie « telle quelle », sans garantie de résultats commerciaux.</li>
                </ul>

                <h4>ARTICLE 10 – TOLÉRANCE</h4>

                <ul>
                    <li>Le non-exercice d’un droit par ITP ne vaut pas renonciation à l’invoquer ultérieurement.</li>
                </ul>
                

                <h4>ARTICLE 11 – INVALIDITÉ PARTIELLE</h4>
                <ul>
                    <li>Si une clause est jugée invalide, les autres restent pleinement applicables.</li>
                </ul>
                    
                <h4>ARTICLE 12 – NOTIFICATIONS ET SUPPORT</h4>

                <p>Toute communication officielle doit être adressée à :</p>
                <ul>
                    <li>ITP – International Trade Policies</li>
                    <li>E-mail : legal@itp-africa.com</li>
                </ul>
                
                

                <h4>ARTICLE 13 – MODIFICATIONS DES CONDITIONS</h4> 
                <ul>
                    <li>ITP peut mettre à jour ces Conditions. Les Utilisateurs seront notifiés par e-mail.</li>
                </ul>

                <h4>ARTICLE 14 – LOI APPLICABLE ET LITIGES</h4>
                    
                <h5>14.1 Loi Applicable
                Les présentes Conditions sont régies par le droit pays du siège d’ITP].</h5>  

                <h5>14.2 Règlement des Litiges 
                En cas de conflit, les Parties s’engagent à privilégier une médiation amiable. À défaut, les tribunaux compétents seront saisis.</h5>

                <p>
                    <p>Date de dernière mise à jour : <span id="date-update">14/05/2025</span></p>
                    <p>© ITP – Tous droits réservés.</p>
                    <p>Cette politique de confidentialité est conçue pour être claire, conforme aux réglementations en vigueur et protectrice des droits des utilisateurs tout en sécurisant les intérêts d’ITP.</p>
                </p>

            </div>
        </div>
    </div>
</main>