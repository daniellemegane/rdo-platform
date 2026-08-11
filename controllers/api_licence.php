<?php
    // Inclus par index.php quand ?page=api_licence
    // Le header Content-Type: application/json est déjà envoyé par index.php.
    // Ce fichier ne doit JAMAIS produire de HTML : uniquement du JSON, puis exit.

    function jsonResponse($data){
        echo json_encode($data);
        exit;
    }

    if(!$_SESSION["authentif"]){
        jsonResponse(["success" => false, "error" => "non_authentifie"]);
    }

    $id_entreprise = $_SESSION["id_entreprise"] ?? null;
    $action = $_GET["action"] ?? "";

    switch($action){

        case "get_id":
            jsonResponse(["id_entreprise" => $id_entreprise]);
            break;

        case "list":
            $req = $bdd->prepare("SELECT * FROM entreprise_licence WHERE id_entreprise = ? ORDER BY date_expiration_licence DESC");
            $req->execute([$id_entreprise]);
            $data = $req->fetchAll(PDO::FETCH_ASSOC);
            jsonResponse(["success" => true, "data" => $data]);
            break;

        case "status":
            $numero = $_GET["numero"] ?? "";

            $req = $bdd->prepare("SELECT date_expiration_licence FROM entreprise_licence WHERE numero_licence = ? AND id_entreprise = ?");
            $req->execute([$numero, $id_entreprise]);
            $licence = $req->fetch(PDO::FETCH_ASSOC);

            if(!$licence){
                jsonResponse(["success" => false, "status" => "introuvable"]);
            }

            $maintenant = new DateTime();
            $expiration = new DateTime($licence["date_expiration_licence"]);
            $diffJours = (int)$maintenant->diff($expiration)->format('%r%a');

            if($diffJours < 0){
                $status = "expired";
            }elseif($diffJours <= 30){
                $status = "expiring_soon";
            }else{
                $status = "active";
            }

            jsonResponse(["success" => true, "status" => $status]);
            break;

        case "create":
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                jsonResponse(["success" => false, "error" => "methode_non_autorisee"]);
            }

            $duree = (int)($_POST["duree"] ?? 12);

            // On récupère un numéro de licence disponible dans le pool
            $req = $bdd->prepare("SELECT numero_licence FROM licence WHERE disponibilite_licence = 1 LIMIT 1");
            $req->execute();
            $licenceDispo = $req->fetch(PDO::FETCH_ASSOC);

            if(!$licenceDispo){
                jsonResponse(["success" => false, "error" => "aucune_licence_disponible"]);
            }

            $numero = $licenceDispo["numero_licence"];
            $dateAbonnement = new DateTime();
            $dateExpiration = (new DateTime())->modify("+$duree months");

            $bdd->beginTransaction();
            try{
                $req = $bdd->prepare("UPDATE licence SET disponibilite_licence = 0 WHERE numero_licence = ?");
                $req->execute([$numero]);

                $req = $bdd->prepare("INSERT INTO entreprise_licence (id_entreprise, numero_licence, duree_entreprise_licence, date_abonnement_licence, date_expiration_licence) VALUES (?, ?, ?, ?, ?)");
                $req->execute([
                    $id_entreprise,
                    $numero,
                    $duree,
                    $dateAbonnement->format("Y-m-d H:i:s"),
                    $dateExpiration->format("Y-m-d H:i:s")
                ]);

                $bdd->commit();
            }catch(Exception $e){
                $bdd->rollBack();
                jsonResponse(["success" => false, "error" => "echec_transaction"]);
            }

            jsonResponse(["success" => true, "licence" => $numero]);
            break;

        case "renew":
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                jsonResponse(["success" => false, "error" => "methode_non_autorisee"]);
            }

            $numero = $_POST["numero"] ?? "";
            $duree = (int)($_POST["duree"] ?? 12);

            $req = $bdd->prepare("SELECT date_expiration_licence FROM entreprise_licence WHERE numero_licence = ? AND id_entreprise = ?");
            $req->execute([$numero, $id_entreprise]);
            $licence = $req->fetch(PDO::FETCH_ASSOC);

            if(!$licence){
                jsonResponse(["success" => false, "error" => "licence_introuvable"]);
            }

            $baseDate = new DateTime($licence["date_expiration_licence"]);
            $maintenant = new DateTime();
            if($baseDate < $maintenant){
                $baseDate = $maintenant;
            }
            $nouvelleExpiration = $baseDate->modify("+$duree months");

            $req = $bdd->prepare("UPDATE entreprise_licence SET date_expiration_licence = ?, duree_entreprise_licence = duree_entreprise_licence + ? WHERE numero_licence = ? AND id_entreprise = ?");
            $req->execute([$nouvelleExpiration->format("Y-m-d H:i:s"), $duree, $numero, $id_entreprise]);

            jsonResponse(["success" => true]);
            break;

        case "validate":
            $numero = $_GET["numero"] ?? "";

            $req = $bdd->prepare("SELECT * FROM entreprise_licence WHERE numero_licence = ? AND id_entreprise = ?");
            $req->execute([$numero, $id_entreprise]);
            $licence = $req->fetch(PDO::FETCH_ASSOC);

            if(!$licence){
                jsonResponse(["success" => false, "error" => "licence_introuvable"]);
            }

            jsonResponse(["success" => true, "data" => $licence]);
            break;

        default:
            jsonResponse(["success" => false, "error" => "action_inconnue"]);
    }
