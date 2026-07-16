<?php

require_once __DIR__ . '/../config/Database.php';

class Categorie {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    
    public function getAll() {
        $query = "SELECT * FROM categories ORDER BY nom";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }
    
    
    public function getById($id) {
        $query = "SELECT * FROM categories WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    public function getByNom($nom) {
        $query = "SELECT * FROM categories WHERE nom = :nom";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['nom' => $nom]);
        return $stmt->fetch();
    }
    
    public function ajouter($nom, $description = '') {
        $query = "INSERT INTO categories (nom, description) VALUES (:nom, :description)";
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'nom' => $nom,
            'description' => $description
        ]);
        
        return ['success' => true, 'message' => 'Catégorie ajoutée avec succès'];
    }
    
    
    public function modifier($id, $nom, $description = '') {
        $query = "UPDATE categories SET nom = :nom, description = :description WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'id' => $id,
            'nom' => $nom,
            'description' => $description
        ]);
        
        return ['success' => true, 'message' => 'Catégorie modifiée avec succès'];
    }
    
    public function supprimer($id) {
        $query = "DELETE FROM categories WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        
        return ['success' => true, 'message' => 'Catégorie supprimée avec succès'];
    }
    

    public function count() {
        $query = "SELECT COUNT(*) as total FROM categories";
        $stmt = $this->db->query($query);
        $result = $stmt->fetch();
        return $result['total'];
    }
}