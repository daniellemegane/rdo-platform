<?php

    include_once "config.php";

    if(isset($_POST["register"])){

        $table="entreprise";

        $nom_entreprise=htmlspecialchars($_POST["nom-entreprise"]);
        $secteur_activite=htmlspecialchars($_POST["secteur-activite"]);
        $localisation=htmlspecialchars($_POST["localisation"]);
        $email=htmlspecialchars($_POST["email"]);
        $nom_user=htmlspecialchars($_POST["nom-user"]);
        $pwd=htmlspecialchars($_POST["pwd"]);

        $req=$bdd->prepare("SELECT email FROM $table WHERE email=?");
        $req->execute(array(
            $email
        ));

        if(!$exist_email=$req->fetch()){
            $req=$bdd->prepare("INSERT INTO $table (nom_entreprise, secteur_activite, localisation, email, nom, mot_de_passe_entreprise) VALUES (?, ?, ?, ?, ?, ?)");

            $req->execute(array(
                $nom_entreprise,
                $secteur_activite,
                $localisation,
                $email,
                $nom_user,
                $pwd
            ));

            // Inscription réussie -> redirection vers la page de connexion
            header("Location: index.php?page=login&registered=1");
            exit;

        }else{
            $_SESSION["register_error"]="Impossible ! Cette adresse email est déjà prise.";
            header("Location: index.php?page=register");
            exit;
        }

    }
