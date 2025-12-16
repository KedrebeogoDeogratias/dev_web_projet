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
    
    /**
     * Creer un nouvel utilisateur
     * @param string $pseudo Le pseudo de l'utilisateur
     * @param string $email L'email de l'utilisateur
     * @param string $motDePasse Le mot de passe (sera hashe)
     * @return bool True si l'insertion a reussi
     */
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
    
    /**
     * Trouver un utilisateur par son pseudo
     * @param string $pseudo Le pseudo a rechercher
     * @return array|false Les donnees de l'utilisateur ou false
     */
    public function trouverParPseudo($pseudo) {
        $sql = "SELECT * FROM utilisateurs WHERE pseudo = :pseudo";
        $requete = $this->pdo->prepare($sql);
        $requete->execute([':pseudo' => $pseudo]);
        
        return $requete->fetch();
    }
    
    /**
     * Trouver un utilisateur par son email
     * @param string $email L'email a rechercher
     * @return array|false Les donnees de l'utilisateur ou false
     */
    public function trouverParEmail($email) {
        $sql = "SELECT * FROM utilisateurs WHERE email = :email";
        $requete = $this->pdo->prepare($sql);
        $requete->execute([':email' => $email]);
        
        return $requete->fetch();
    }
    
    /**
     * Trouver un utilisateur par son ID
     * @param int $id L'ID de l'utilisateur
     * @return array|false Les donnees de l'utilisateur ou false
     */
    public function trouverParId($id) {
        $sql = "SELECT * FROM utilisateurs WHERE id = :id";
        $requete = $this->pdo->prepare($sql);
        $requete->execute([':id' => $id]);
        
        return $requete->fetch();
    }
    
    /**
     * Verifier si le mot de passe est correct
     * @param string $motDePasse Le mot de passe saisi
     * @param string $hash Le hash stocke en base
     * @return bool True si le mot de passe est correct
     */
    public function verifierMotDePasse($motDePasse, $hash) {
        return password_verify($motDePasse, $hash);
    }
    
    /**
     * Verifier si un pseudo existe deja
     * @param string $pseudo Le pseudo a verifier
     * @return bool True si le pseudo existe
     */
    public function pseudoExiste($pseudo) {
        $utilisateur = $this->trouverParPseudo($pseudo);
        return $utilisateur !== false;
    }
    
    /**
     * Verifier si un email existe deja
     * @param string $email L'email a verifier
     * @return bool True si l'email existe
     */
    public function emailExiste($email) {
        $utilisateur = $this->trouverParEmail($email);
        return $utilisateur !== false;
    }
}
?>
