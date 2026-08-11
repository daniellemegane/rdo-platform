<?php

    include_once "config.php";

    $table = "licence";

    function generateNumeroLicence(){
        $char = range('A', 'Z');
        $digit = range(0, 9);
        $plage = array_merge($char, $digit);
        
        $numero = "";
        
        for ($i = 1; $i <= 5; $i++) { 
            for ($j = 1; $j <= 5; $j++) { 
                $numero .= $plage[random_int(0, sizeof($plage) - 1)];
            }
            if($i < 5){
                $numero .= "-";
            }
        }
        
        return $numero;
    }

    function createLicence($userId, $productId, $expiryDate = null) {
        global $bdd;
        $numeroLicence = generateNumeroLicence();
        
        $req = $bdd->prepare("INSERT INTO licence (numero_licence, user_id, product_id, date_creation, date_expiration, statut) 
                             VALUES (:numero, :user_id, :product_id, NOW(), :expiry, 'active')");
        $req->execute([
            "numero" => $numeroLicence,
            "user_id" => $userId,
            "product_id" => $productId,
            "expiry" => $expiryDate
        ]);
        
        return $numeroLicence;
    }

    function validateLicence($numeroLicence) {
        global $bdd;
        $req = $bdd->prepare("SELECT * FROM licence WHERE numero_licence = :numero AND statut = 'active'");
        $req->execute(["numero" => $numeroLicence]);
        return $req->fetch();
    }

    function revokeLicence($numeroLicence) {
        global $bdd;
        $req = $bdd->prepare("UPDATE licence SET statut = 'revoked' WHERE numero_licence = :numero");
        $req->execute(["numero" => $numeroLicence]);
    }