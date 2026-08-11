<?php

header('Content-Type: application/json');
include_once "../models/numero_licence.php";

$action = $_GET['action'] ?? '';
$response = [];

switch($action) {
    case 'create':
        $id_entreprise = $_POST['id_entreprise'] ?? null;
        $duree = $_POST['duree'] ?? 12;
        $numero = createLicence($id_entreprise, $duree);
        $response = $numero ? 
            ['success' => true, 'licence' => $numero] :
            ['success' => false, 'message' => 'Erreur'];
        break;
        
    case 'validate':
        $numero = $_GET['numero'] ?? '';
        $licence = validateLicence($numero);
        $response = $licence ? 
            ['success' => true, 'data' => $licence] :
            ['success' => false, 'message' => 'Invalide'];
        break;
        
    case 'status':
        $numero = $_GET['numero'] ?? '';
        $status = checkLicenceStatus($numero);
        $response = ['status' => $status];
        break;
        
    case 'renew':
        $numero = $_POST['numero'] ?? '';
        $duree = $_POST['duree'] ?? 12;
        $result = renewLicence($numero, $duree);
        $response = $result ? 
            ['success' => true] :
            ['success' => false];
        break;
        
    case 'list':
        $id_entreprise = $_GET['id_entreprise'] ?? null;
        $licences = getAllLicences($id_entreprise);
        $response = ['success' => true, 'data' => $licences];
        break;
        
    default:
        $response = ['success' => false, 'message' => 'Action non reconnue'];
}

echo json_encode($response);