<?php
session_start();
require_once 'classes/Admin.php';


Admin::requireAdmin();


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin.php?message=Méthode non autorisée&type=error");
    exit();
}


if (!isset($_POST['action'])) {
    header("Location: admin.php?message=Action non spécifiée&type=error");
    exit();
}

$action = $_POST['action'];
$admin = new Admin();

switch ($action) {  //Structure switch pour exécuter l'action appropriée
    case 'add_recette':
        
        $required = ['titre', 'description', 'ingredients', 'instructions', 
                     'temps_preparation', 'nombre_personnes', 'difficulte', 
                     'categorie_id', 'image_url'];  // Liste des champs obligatoires
        
        $missing = [];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $missing[] = $field;  /// Ajoute les champs manquants
            }
        }
        
        if (!empty($missing)) {
            $message = "Champs manquants : " . implode(', ', $missing);
            header("Location: admin.php?message=" . urlencode($message) . "&type=error");
            exit();
        }
        

        $data = [
            'titre' => trim($_POST['titre']),
            'description' => trim($_POST['description']),
            'ingredients' => trim($_POST['ingredients']),
            'instructions' => trim($_POST['instructions']),
            'temps_preparation' => (int)$_POST['temps_preparation'],
            'nombre_personnes' => (int)$_POST['nombre_personnes'],
            'difficulte' => $_POST['difficulte'],
            'categorie_id' => (int)$_POST['categorie_id'],
            'image_url' => trim($_POST['image_url'])
        ];
        
        $result = $admin->ajouterRecette($data);
        break;
    
    case 'edit_recette':
        
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        
        if ($id <= 0) {
            header("Location: admin.php?message=ID invalide&type=error");
            exit();
        }
        
        
        $required = ['titre', 'description', 'ingredients', 'instructions', 
                     'temps_preparation', 'nombre_personnes', 'difficulte', 
                     'categorie_id', 'image_url'];
        
        $missing = [];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $missing[] = $field;
            }
        }
        
        if (!empty($missing)) {
            $message = "Champs manquants : " . implode(', ', $missing);
            header("Location: admin.php?message=" . urlencode($message) . "&type=error");
            exit();
        }
        
    
        $data = [
            'titre' => trim($_POST['titre']),
            'description' => trim($_POST['description']),
            'ingredients' => trim($_POST['ingredients']),
            'instructions' => trim($_POST['instructions']),
            'temps_preparation' => (int)$_POST['temps_preparation'],
            'nombre_personnes' => (int)$_POST['nombre_personnes'],
            'difficulte' => $_POST['difficulte'],
            'categorie_id' => (int)$_POST['categorie_id'],
            'image_url' => trim($_POST['image_url'])
        ];
        
        $result = $admin->modifierRecette($id, $data);
        break;
        
    case 'delete_recette':
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        
        if ($id <= 0) {
            header("Location: admin.php?message=ID invalide&type=error");
            exit();
        }
        
        $result = $admin->supprimerRecette($id);
        break;
        
    case 'delete_user':
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        
        if ($id <= 0) {
            header("Location: admin.php?message=ID invalide&type=error");
            exit();
        }
        
        $result = $admin->supprimerUser($id);
        break;
        
    case 'delete_comment':
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        
        if ($id <= 0) {
            header("Location: admin.php?message=ID invalide&type=error");//on redirige vers admin.php
            exit();
        }
        
        $result = $admin->supprimerCommentaire($id);
        break;
        
    default:
        $result = [
            'success' => false,
            'message' => 'Action non reconnue'
        ];
        break;
}


$type = $result['success'] ? 'success' : 'error';
$message = urlencode($result['message']);

header("Location: admin.php?message={$message}&type={$type}");
exit();