<?php

    try {
        
        // Initialisation des parametres de connexion
        $bd="rdo_platform";
        $host="localhost";
        $user="root";
        $password="";

        // Connexion a la base de donnees 
        $bdd=new PDO("mysql:host=$host;dbname=$bd", $user, $password);

        // Demarrage de la session 
        if(!isset($_SESSION)){
            session_start();
        }

        // Declaration des variables de session
        if(!isset($_SESSION["authentif"])){
            $_SESSION["authentif"]=false;
        }

        if(!isset($_SESSION["id_entreprise"])){
            $_SESSION["id_entreprise"]=0;
            $_SESSION["nom_entreprise"]="";
            $_SESSION["secteur_activite"]="";
            $_SESSION["localisation"]="";
            $_SESSION["email"]="";
            $_SESSION["nom"]="";
            $_SESSION["mdp"]="";
        }

    } catch (PDOException $e) {
        
        echo("Un probleme est survenu lors de la connexion a la base de donnees : $e");

    }