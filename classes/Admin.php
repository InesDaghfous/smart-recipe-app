<?php


require_once __DIR__ . '/User.php';
require_once __DIR__ . '/Recette.php';
require_once __DIR__ . '/Commentaire.php';
require_once __DIR__ . '/Categorie.php';
require_once __DIR__ . '/Favori.php';

class Admin {
    private $userObj;
    private $recetteObj;
    private $commentaireObj;
    private $categorieObj;
    private $favoriObj;
    
    public function __construct() {
        $this->userObj = new User();
        $this->recetteObj = new Recette();
        $this->commentaireObj = new Commentaire();
        $this->categorieObj = new Categorie();
        $this->favoriObj = new Favori();
    }
    
    
    public static function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
    
    
    public static function requireAdmin() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit();
        }
        
        if (!self::isAdmin()) {
            header("Location: index.php");
            exit();
        }
    }
    
    
    public function getStats() {
        return [
            'users' => $this->userObj->count(),
            'recettes' => $this->recetteObj->count(),
            'commentaires' => $this->commentaireObj->count()
        ];
    }
    
    
    public function getAllRecettes() {
        return $this->recetteObj->getAll();
    }
    

    public function getAllCategories() {
        return $this->categorieObj->getAll();
    }
    
    
    public function getAllUsers() {
        return $this->userObj->getAll();
    }
    
    public function getAllCommentaires() {
        return $this->commentaireObj->getAll();
    }
    
    public function ajouterRecette($data) {
        return $this->recetteObj->ajouter($data);
    }
    
    
    public function modifierRecette($id, $data) {
        return $this->recetteObj->modifier($id, $data);
    }
    
    
    public function supprimerRecette($id) {
        return $this->recetteObj->supprimer($id);
    }
    
    
    public function supprimerUser($id) {
        
        if ($id == $_SESSION['user_id']) {
            return ['success' => false, 'message' => 'Vous ne pouvez pas supprimer votre propre compte'];
        }
        
        return $this->userObj->supprimer($id);
    }
    

    public function supprimerCommentaire($id) {
        return $this->commentaireObj->supprimer($id);
    }
}