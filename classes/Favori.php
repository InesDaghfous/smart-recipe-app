<?php

require_once __DIR__ . '/../config/Database.php';

class Favori {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    // Récupérer les favoris d'un utilisateur
    public function getByUser($userId) {
        $query = "SELECT r.*, c.nom as categorie_nom, f.date_ajout
                  FROM recettes r 
                  LEFT JOIN categories c ON r.categorie_id = c.id 
                  INNER JOIN favoris f ON r.id = f.recette_id 
                  WHERE f.user_id = :user_id 
                  ORDER BY f.date_ajout DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }
    
    
    public function isFavori($recetteId, $userId) {
        $query = "SELECT id FROM favoris WHERE recette_id = :recette_id AND user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'recette_id' => $recetteId,
            'user_id' => $userId
        ]);
        return $stmt->rowCount() > 0; //retourne true si la recette est deja en favoris sinon false
    }
    
    public function ajouter($recetteId, $userId) {
        if ($this->isFavori($recetteId, $userId)) {
            return ['success' => false, 'message' => 'Déjà en favoris'];
        }
        
        $query = "INSERT INTO favoris (recette_id, user_id, date_ajout) 
                  VALUES (:recette_id, :user_id, NOW())";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'recette_id' => $recetteId,
            'user_id' => $userId
        ]);
        
        return ['success' => true, 'action' => 'added', 'message' => 'Ajouté aux favoris'];
    }
    
    
    public function supprimer($recetteId, $userId) {
        $query = "DELETE FROM favoris WHERE recette_id = :recette_id AND user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'recette_id' => $recetteId,
            'user_id' => $userId
        ]);
        
        return ['success' => true, 'action' => 'removed', 'message' => 'Retiré des favoris'];
    }
    

    public function toggle($recetteId, $userId) { //Ajoute si absent, supprime si présent
        if ($this->isFavori($recetteId, $userId)) {
            return $this->supprimer($recetteId, $userId);
        } else {
            return $this->ajouter($recetteId, $userId);
        }
    }
    
    
    public function countByUser($userId) {
        $query = "SELECT COUNT(*) as total FROM favoris WHERE user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['user_id' => $userId]);
        $result = $stmt->fetch();
        return $result['total'];
    }
}