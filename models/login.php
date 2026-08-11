<?php

    include_once "config.php";

    if(isset($_POST["login"])){

        $table="entreprise";

        $email=htmlspecialchars($_POST["email"]);
        $pwd=htmlspecialchars($_POST["pwd"]);

        $req=$bdd->query("SELECT * FROM $table");

        while ($entreprise=$req->fetch()) {
            if($entreprise["email"]==$email){
                if($entreprise["mot_de_passe_entreprise"]==$pwd){
                    $_SESSION["authentif"]=true;

                    $_SESSION["id_entreprise"]=$entreprise["id_entreprise"];
                    $_SESSION["nom_entreprise"]=$entreprise["nom_entreprise"];
                    $_SESSION["secteur_activite"]=$entreprise["secteur_activite"];
                    $_SESSION["localisation"]=$entreprise["localisation"];
                    $_SESSION["email"]=$entreprise["email"];
                    $_SESSION["nom"]=$entreprise["nom"];
                    $_SESSION["mdp"]=$entreprise["mot_de_passe_entreprise"];
                }
                break;
            }
        }

        if(!$_SESSION["authentif"]){
            echo "<script>
                    notif('vos identifiants son incorrects')
                </script>";
        }else{
            echo "<script>
                    notif('Super! Vous etes connecte')
                </script>";
        }

    }elseif(isset($_GET["disconnect"]) && $_GET["disconnect"]==true){
        $_SESSION["authentif"]=false;
    }