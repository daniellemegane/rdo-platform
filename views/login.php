<?php
    // Message flash après une inscription réussie
    $justRegistered = isset($_GET["registered"]) && $_GET["registered"]=="1";
?>
<div class="rdo-login-page">

    <div class="rdo-login-dots"></div>

    <div class="rdo-login-top">
        <a href="index.php" class="brand"><span class="mark">RO</span> RdO Platform</a>
    </div>

    <div class="rdo-login-wrap">
        <div class="card">
            <span class="eyebrow">Connexion</span>
            <h1>Content de vous revoir</h1>
            <p class="sub">Connectez-vous pour accéder à votre espace RdO Platform.</p>

            <form action="." method="post">

                <div class="field">
                    <label for="logemail">Adresse email</label>
                    <input type="email" id="logemail" name="email" placeholder="vous@entreprise.com" required>
                </div>

                <div class="field">
                    <label for="logpwd">Mot de passe</label>
                    <input type="password" id="logpwd" name="pwd" placeholder="Votre mot de passe" required>
                </div>

                <button type="submit" name="login" value="1" class="submit-btn">Se connecter</button>
            </form>

            <p class="switch">Pas encore de compte ? <a href="index.php?page=register">Créer un compte</a></p>
        </div>
    </div>

</div>

<?php if($justRegistered): ?>
<script>
    window.addEventListener("load", ()=>{
        notif("Compte créé avec succès ! Connectez-vous.");
    });
</script>
<?php endif; ?>
