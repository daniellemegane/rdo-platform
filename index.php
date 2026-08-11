<?php
    include_once "models/config.php";

    // Routage API : intercepte ?page=api_licence AVANT tout affichage HTML
    // et renvoie exclusivement du JSON. Doit rester la toute première chose
    // exécutée dans ce fichier (avant le <!DOCTYPE html>).
    if(isset($_GET["page"]) && $_GET["page"]=="api_licence"){
        header("Content-Type: application/json; charset=utf-8");
        include_once "controllers/api_licence.php";
        exit;
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="refresh" content="">

    <meta name="theme-color" content="#1a516f">

    <link rel="shortcut icon" href="images/itp.png" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/loading.css">
    <link rel="stylesheet" href="styles/authentification.css">
    <link rel="stylesheet" href="styles/interface-gestion.css">
    <link rel="stylesheet" href="styles/languages.css">
    <link rel="stylesheet" href="styles/apply-opr.css">
    <link rel="stylesheet" href="styles/home.css">
    <link rel="stylesheet" href="styles/register.css">
    <link rel="stylesheet" href="styles/privacy.css">
    <link rel="stylesheet" href="styles/login.css">

    <link rel="stylesheet" href="styles/responsive.css">

    <link rel="manifest" href="manifest.json">

    <script src="https://static.elfsight.com/platform/platform.js"></script>

    <script src="views/main.js" defer></script>
    <script src="views/applyOpr.js" defer></script>

    <script>

        // Permet verifier au chargement de la fenetre si la technologie des services workers  est prit en compte par le navigateur avant d'enregistrer notre service worker "ServiceWorker.js" ... dans le cas contraire on ne l'enregistre pas et on alerte l'utilisateur

        window.addEventListener("load", ()=>{
            if("serviceWorker" in navigator){
                navigator.serviceWorker.register("ServiceWorker.js")
            }else{
                alert("Votre navigateur n'implémente pas les PWA car il  ne supporte pas les services workers")
            }
        })

        function notif(text){
            notification.innerText=text
            notification.style.animation="showNotif 5s forwards"
        }

    </script>

    <?php
        include_once "models/config.php";
        include_once "models/login.php";
        include_once "models/register.php";
        include_once "models/marketStudy.php";
        
        // $_SESSION["authentif"]=false;
    ?>

    <title>RdO Platform</title>

</head><body>

    <?php include_once "views/loading.html"; ?>

    <!-- notification flottante -->
    <div id="notification">Super! Une notif 😎</div>

    <?php
        $page = $_GET["page"] ?? "home";

        if(!$_SESSION["authentif"]){
            switch($page){
                case "register":
                    include_once "views/register.php";
                    break;
                case "login":
                    include_once "views/login.php";
                    break;
                case "privacy":
                    include_once "views/privacy.php";
                    break;
                default:
                    include_once "views/home.php";
            }
        }else{
            include_once "views/main.php";
        }
    ?>

    <script>
        window.addEventListener("load", ()=>{
            loading.style.transform="translateY(-100%)"
        })
    </script>

</body>
</html>