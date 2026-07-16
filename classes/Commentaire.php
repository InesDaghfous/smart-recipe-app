<?php

require_once __DIR__ . '/../config/Database.php';

class Commentaire {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    
    public function getAll() {
        $query = "SELECT c.*, 
                  u.nom as auteur_nom, 
                  u.prenom as auteur_prenom, 
                  r.titre as recette_titre,
                  DATE_FORMAT(c.date_commentaire, '%d/%m/%Y à %H:%i') as date_formatted
                  FROM commentaires c
                  INNER JOIN users u ON c.user_id = u.id
                  INNER JOIN recettes r ON c.recette_id = r.id
                  ORDER BY c.date_commentaire DESC";
        
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }
    

    public function getByRecette($recetteId) {
        $query = "SELECT c.*, u.prenom, u.nom, 
                  DATE_FORMAT(c.date_commentaire, '%d/%m/%Y à %H:%i') as date_formatted
                  FROM commentaires c
                  INNER JOIN users u ON c.user_id = u.id
                  WHERE c.recette_id = :recette_id
                  ORDER BY c.date_commentaire DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute(['recette_id' => $recetteId]);
        return $stmt->fetchAll();
    }
    
    
    public function getById($id) {
        $query = "SELECT * FROM commentaires WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    
    public function ajouter($recetteId, $userId, $commentaire) {
        if (empty($commentaire)) {
            return ['success' => false, 'message' => 'Le commentaire ne peut pas être vide.'];
        }
        
        $query = "INSERT INTO commentaires (recette_id, user_id, commentaire, date_commentaire) 
                  VALUES (:recette_id, :user_id, :commentaire, NOW())";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'recette_id' => $recetteId,
            'user_id' => $userId,
            'commentaire' => $commentaire
        ]);
        
        return ['success' => true, 'message' => 'Commentaire ajouté avec succès !'];
    }
    
    
    public function modifier($id, $commentaire) {
        $query = "UPDATE commentaires SET commentaire = :commentaire WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'id' => $id,
            'commentaire' => $commentaire
        ]);
        
        return ['success' => true, 'message' => 'Commentaire modifié avec succès'];
    }
    
    
    public function supprimer($id) {
        $query = "DELETE FROM commentaires WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        
        return ['success' => true, 'message' => 'Commentaire supprimé avec succès'];
    }
    
    //les  commentaires d'une recette
    public function countByRecette($recetteId) {
        $query = "SELECT COUNT(*) as total FROM commentaires WHERE recette_id = :recette_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['recette_id' => $recetteId]);
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    //tous les commentaires
    public function count() {
        $query = "SELECT COUNT(*) as total FROM commentaires";
        $stmt = $this->db->query($query);
        $result = $stmt->fetch();
        return $result['total'];
    }
}