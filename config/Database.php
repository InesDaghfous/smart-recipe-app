<?php
// config/Database.php

class Database {
    private $pdo;
    
    private $host = 'localhost';
    private $dbname = 'recettes_cuisine';
    private $username = 'root';
    private $password = '';
    private $port = '3306';
    
    public function __construct() {
        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset=utf8mb4";
            
            $this->pdo = new PDO(
                $dsn,
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
            
        } catch(PDOException $e) {
            die("<h2 style='color: red;'>Erreur de connexion : " . $e->getMessage() . "</h2>");
        }
    }
    
    public function getConnection() {
        return $this->pdo;
    }
}