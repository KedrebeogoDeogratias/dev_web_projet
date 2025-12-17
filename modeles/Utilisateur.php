<?php
/**
 * Modele Utilisateur
 * Gere les operations sur la table utilisateurs
 */

class Utilisateur {
    
    // Connexion a la base de donnees
    private $pdo;
    
    /**
     * Constructeur - recoit la connexion PDO
     */
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
  
    public function creer($pseudo, $email, $motDePasse) {
        // Hashage du mot de passe pour la securite
        $motDePasseHash = password_hash($motDePasse, PASSWORD_DEFAULT);
        
        // Requete d'insertion
        $sql = "INSERT INTO utilisateurs (pseudo, email, mot_de_passe) VALUES (:pseudo, :email, :mot_de_passe)";
        $requete = $this->pdo->prepare($sql);
        
        return $requete->execute([
            ':pseudo' => $pseudo,
            ':email' => $email,
            ':mot_de_passe' => $motDePasseHash
        ]);
    }
    
    
    public function trouverParPseudo($pseudo) {
        $sql = "SELECT * FROM utilisateurs WHERE pseudo = :pseudo";
        $requete = $this->pdo->prepare($sql);
        $requete->execute([':pseudo' => $pseudo]);
        
        return $requete->fetch();
    }
    
    
    public function trouverParEmail($email) {
        $sql = "SELECT * FROM utilisateurs WHERE email = :email";
        $requete = $this->pdo->prepare($sql);
        $requete->execute([':email' => $email]);
        
        return $requete->fetch();
    }
    
  
    public function trouverParId($id) {
        $sql = "SELECT * FROM utilisateurs WHERE id = :id";
        $requete = $this->pdo->prepare($sql);
        $requete->execute([':id' => $id]);
        
        return $requete->fetch();
    }
    
  
    public function verifierMotDePasse($motDePasse, $hash) {
        return password_verify($motDePasse, $hash);
    }
    
  
    public function pseudoExiste($pseudo) {
        $utilisateur = $this->trouverParPseudo($pseudo);
        return $utilisateur !== false;
    }
    
  
    public function emailExiste($email) {
        $utilisateur = $this->trouverParEmail($email);
        return $utilisateur !== false;
    }
}
?>
