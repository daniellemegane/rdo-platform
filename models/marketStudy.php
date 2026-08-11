<?php

    if(isset($_POST["analyse-marche"])){

        $codeHS=$_POST["code-hs"];


        $table1="membres_zlecaf";
        $table2="tarif_sous_region";

        $req=$bdd->prepare("SELECT M.pays_membres_zlecaf, M.id_sous_region, T.classe_tarif_sous_region FROM $table1 AS M, $table2 AS T WHERE M.id_sous_region=T.id_sous_region AND T.code_hs_tarif=?");

        $req->execute(array($codeHS));

        // $req->fetchAll(PDO::FETCH_ASSOC);

        $res_analyse=array();

        while($res=$req->fetch()){
            $res_analyse[$res["pays_membres_zlecaf"]]=$res["classe_tarif_sous_region"];
        }

    }
