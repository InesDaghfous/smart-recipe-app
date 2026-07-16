<?php


require_once __DIR__ . '/../config/Database.php';

class Recette {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    

    public function getAll($filters = []) {
        $query = "SELECT r.*, c.nom as categorie_nom, 
                  5.0 as note_moyenne
                  FROM recettes r 
                  LEFT JOIN categories c ON r.categorie_id = c.id
                  WHERE 1=1";
        
        $params = [];
        //C’est utilisé pour pouvoir ajouter facilement d’autres conditions avec AND après.
        
        if (!empty($filters['categorie'])) {
            $query .= " AND c.nom = :categorie";
            $params['categorie'] = $filters['categorie'];
        }
        

        if (!empty($filters['categorie_id'])) {
            $query .= " AND r.categorie_id = :categorie_id";
            $params['categorie_id'] = $filters['categorie_id'];
        }
        
        if (!empty($filters['difficulte'])) {
            $query .= " AND r.difficulte = :difficulte";
            $params['difficulte'] = $filters['difficulte'];
        }
        
        if (!empty($filters['temps_max']) && $filters['temps_max'] > 0) {
            $query .= " AND r.temps_preparation <= :temps_max";
            $params['temps_max'] = $filters['temps_max'];
        }
        
        $query .= " ORDER BY r.date_creation DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(); //fetchAll() retourne toutes les lignes obtenues par la requête SQL dans un tableau (array).
    }
    
    
    public function getById($id) {
        $query = "SELECT r.*, c.nom as categorie_nom,
                  5.0 as note_moyenne
                  FROM recettes r 
                  LEFT JOIN categories c ON r.categorie_id = c.id 
                  WHERE r.id = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function ajouter($data) {
        $query = "INSERT INTO recettes (titre, description, ingredients, instructions, 
                  temps_preparation, nombre_personnes, difficulte, categorie_id, image_url, date_creation) 
                  VALUES (:titre, :description, :ingredients, :instructions, 
                  :temps_preparation, :nombre_personnes, :difficulte, :categorie_id, :image_url, NOW())";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'titre' => $data['titre'],
            'description' => $data['description'],
            'ingredients' => $data['ingredients'],
            'instructions' => $data['instructions'],
            'temps_preparation' => $data['temps_preparation'],
            'nombre_personnes' => $data['nombre_personnes'],
            'difficulte' => $data['difficulte'],
            'categorie_id' => $data['categorie_id'],
            'image_url' => $data['image_url']
        ]);
        
        return ['success' => true, 'message' => 'Recette ajoutée avec succès'];
    }
    
    
    public function modifier($id, $data) {
        try{

        
        $query = "UPDATE recettes SET 
                  titre = :titre, 
                  description = :description, 
                  ingredients = :ingredients, 
                  instructions = :instructions, 
                  temps_preparation = :temps_preparation, 
                  nombre_personnes = :nombre_personnes, 
                  difficulte = :difficulte, 
                  categorie_id = :categorie_id, 
                  image_url = :image_url, 
                  date_modification = NOW() 
                  WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'id' => $id,
            'titre' => $data['titre'],
            'description' => $data['description'],
            'ingredients' => $data['ingredients'],
            'instructions' => $data['instructions'],
            'temps_preparation' => $data['temps_preparation'],
            'nombre_personnes' => $data['nombre_personnes'],
            'difficulte' => $data['difficulte'],
            'categorie_id' => $data['categorie_id'],
            'image_url' => $data['image_url']
            
        ]);
         return ['success' => true, 'message' => 'Recette modifiée avec succès'];
         }
        catch(Exception $e) {
        return ['success' => false, 'message' => 'Erreur: ' . $e->getMessage()];
        
        
    }
    }
    
    
    public function supprimer($id) {
        $this->db->beginTransaction(); //on commence une opération “groupée” Pour regrouper plusieurs actions

        
        try {
            
            $query = "DELETE FROM commentaires WHERE recette_id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->execute(['id' => $id]);
            
            
            $query = "DELETE FROM favoris WHERE recette_id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->execute(['id' => $id]);
            
    
            $query = "DELETE FROM recettes WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->execute(['id' => $id]);
            
            $this->db->commit();
            
            return ['success' => true, 'message' => 'Recette supprimée avec succès'];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Erreur lors de la suppression: ' . $e->getMessage()];
        }
    }
    
    
    public function count() {
        $query = "SELECT COUNT(*) as total FROM recettes";
        $stmt = $this->db->query($query);
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    
    public function rechercher($terme) {
        $query = "SELECT r.*, c.nom as categorie_nom,
                  5.0 as note_moyenne
                  FROM recettes r 
                  LEFT JOIN categories c ON r.categorie_id = c.id
                  WHERE r.titre LIKE :terme 
                  OR r.description LIKE :terme
                  OR r.ingredients LIKE :terme
                  ORDER BY r.date_creation DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute(['terme' => "%$terme%"]);
        return $stmt->fetchAll();
    }
}