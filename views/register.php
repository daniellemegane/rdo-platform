<?php
    $registerError = $_SESSION["register_error"] ?? null;
    unset($_SESSION["register_error"]);
?>
<div class="rdo-register-page">

    <div class="rdo-reg-dots"></div>

    <div class="rdo-reg-top">
        <a href="index.php" class="brand"><span class="mark">RO</span> RdO Platform</a>
    </div>

    <div class="rdo-reg-wrap">
        <div class="card">
            <span class="eyebrow">Inscription</span>
            <h1>Créer un compte</h1>
            <p class="sub">Entrez les informations de votre entreprise pour commencer à qualifier vos marchandises.</p>

            <form action="." method="post">

                <div class="field">
                    <label for="nom-entreprise">Nom de l'entreprise</label>
                    <input type="text" id="nom-entreprise" name="nom-entreprise" placeholder="Ex: Société Africa Trade" required>
                </div>

                <div class="field">
                    <label for="secteur-activite">Secteur d'activité</label>
                    <select id="secteur-activite" name="secteur-activite" required>
                        <option value="" disabled selected></option>
                        <option value="commerce international">Commerce international</option>
                        <option value="economie">Economie</option>
                    </select>
                </div>

                <div class="field">
                    <label for="localisation">Localisation</label>
                    <input type="text" id="localisation" name="localisation" placeholder="Pays - Ville - Quartier" required>
                </div>

                <div class="field">
                    <label for="email">Adresse email</label>
                    <input type="email" id="email" name="email" placeholder="vous@entreprise.com" required>
                </div>

                <div class="field">
                    <label for="nom-user">Votre nom</label>
                    <input type="text" id="nom-user" name="nom-user" placeholder="Jiordi Diviera" required>
                </div>

                <div class="row-2">
                    <div class="field">
                        <label for="pwd">Mot de passe</label>
                        <input type="password" id="pwd" name="pwd" placeholder="8 caractères minimum" required minlength="8">
                    </div>
                    <div class="field">
                        <label for="pwd2">Confirmer</label>
                        <input type="password" id="pwd2" name="pwd2" placeholder="Répétez le mot de passe" required minlength="8">
                    </div>
                </div>

                <button type="submit" name="register" value="1" class="submit-btn">S'inscrire</button>

                <p class="legal">
                    En cliquant sur continuer, vous acceptez nos <a href="#">Conditions d'utilisation</a> et notre <a href="index.php?page=privacy">Politique de confidentialité</a>.
                </p>
            </form>

            <p class="switch">Vous avez déjà un compte ? <a href="index.php?page=login">Connectez-vous</a></p>
        </div>
    </div>

</div>

<?php if($registerError): ?>
<script>
    window.addEventListener("load", ()=>{
        notif(<?php echo json_encode($registerError); ?>);
    });
</script>
<?php endif; ?>
