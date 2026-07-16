<?php


require_once __DIR__ . '/../config/Database.php';

class User {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    
    public function getAll() {
        $query = "SELECT id, nom, prenom, email, role, 
                  DATE_FORMAT(date_inscription, '%d/%m/%Y') as date_inscription_formatted 
                  FROM users 
                  ORDER BY date_inscription DESC";
        
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }
    
    
    public function getById($id) {
        $query = "SELECT id, nom, prenom, email, role, date_inscription 
                  FROM users 
                  WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    

    private function emailExists($email) {
        $query = "SELECT id FROM users WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['email' => $email]);
        return $stmt->rowCount() > 0;
    }
    
    
    public function register($prenom, $nom, $email, $password) {
        if (empty($prenom) || empty($nom) || empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Tous les champs sont obligatoires.'];
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => "L'adresse email n'est pas valide."];
        }
        
        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Le mot de passe doit contenir au moins 6 caractères.'];
        }
        
        if ($this->emailExists($email)) {
            return ['success' => false, 'message' => 'Cette adresse email est déjà utilisée.'];
        }
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO users (prenom, nom, email, role, password) 
                  VALUES (:prenom, :nom, :email, 'user', :password)";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'prenom' => $prenom,
            'nom' => $nom,
            'email' => $email,
            'password' => $hashedPassword
        ]);
        
        return ['success' => true, 'message' => 'Compte créé avec succès !'];
    }
    

    public function login($email, $password) {
        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Veuillez remplir tous les champs.'];
        }
        
        $query = "SELECT id, prenom, nom, email, role, password 
                  FROM users 
                  WHERE email = :email";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute(['email' => $email]);
        
        if ($stmt->rowCount() === 1) {
            $user = $stmt->fetch();
            
            if (password_verify($password, $user['password'])) {
                return [
                    'success' => true,
                    'user' => [
                        'id' => $user['id'],
                        'prenom' => $user['prenom'],
                        'nom' => $user['nom'],
                        'email' => $user['email'],
                        'role' => $user['role']
                    ]
                ];
            }
        }
        
        return ['success' => false, 'message' => 'Email ou mot de passe incorrect.'];
    }
    
    
    public function supprimer($id) {
        $this->db->beginTransaction();
        
        
        $query = "DELETE FROM commentaires WHERE user_id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        
    
        $query = "DELETE FROM favoris WHERE user_id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        
    
        $query = "DELETE FROM users WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        
        $this->db->commit();
        
        return ['success' => true, 'message' => 'Utilisateur supprimé avec succès'];
    }
    
    public function count() {
        $query = "SELECT COUNT(*) as total FROM users";
        $stmt = $this->db->query($query);
        $result = $stmt->fetch();
        return $result['total'];
    }
}