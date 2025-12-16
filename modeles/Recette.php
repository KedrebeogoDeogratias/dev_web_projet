<?php
/**
 * Modele Recette
 * Gere les operations sur la table recettes
 */

class Recette {
    
    // Connexion a la base de donnees
    private $pdo;
    
    /**
     * Constructeur - recoit la connexion PDO
     */
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Creer une nouvelle recette
     * @param int $idUtilisateur L'ID de l'auteur
     * @param string $titre Le titre de la recette
     * @param string $description La description
     * @param string $ingredients Les ingredients
     * @param string $etapes Les etapes de preparation
     * @param string|null $image Le nom du fichier image
     * @return bool True si l'insertion a reussi
     */
    public function creer($idUtilisateur, $titre, $description, $ingredients, $etapes, $image = null) {
        $sql = "INSERT INTO recettes (id_utilisateur, titre, description, ingredients, etapes, image) 
                VALUES (:id_utilisateur, :titre, :description, :ingredients, :etapes, :image)";
        
        $requete = $this->pdo->prepare($sql);
        
        return $requete->execute([
            ':id_utilisateur' => $idUtilisateur,
            ':titre' => $titre,
            ':description' => $description,
            ':ingredients' => $ingredients,
            ':etapes' => $etapes,
            ':image' => $image
        ]);
    }
    
    /**
     * Recuperer toutes les recettes
     * @return array Liste de toutes les recettes
     */
    public function recupererTout() {
        $sql = "SELECT recettes.*, utilisateurs.pseudo 
                FROM recettes 
                JOIN utilisateurs ON recettes.id_utilisateur = utilisateurs.id 
                ORDER BY recettes.date_creation DESC";
        
        $requete = $this->pdo->query($sql);
        return $requete->fetchAll();
    }
    
    /**
     * Recuperer les dernieres recettes (pour l'accueil)
     * @param int $limite Nombre de recettes a recuperer
     * @return array Liste des dernieres recettes
     */
    public function recupererDernieres($limite = 6) {
        $sql = "SELECT recettes.*, utilisateurs.pseudo 
                FROM recettes 
                JOIN utilisateurs ON recettes.id_utilisateur = utilisateurs.id 
                ORDER BY recettes.date_creation DESC 
                LIMIT :limite";
        
        $requete = $this->pdo->prepare($sql);
        $requete->bindValue(':limite', $limite, PDO::PARAM_INT);
        $requete->execute();
        
        return $requete->fetchAll();
    }
    
    /**
     * Trouver une recette par son ID
     * @param int $id L'ID de la recette
     * @return array|false Les donnees de la recette ou false
     */
    public function trouverParId($id) {
        $sql = "SELECT recettes.*, utilisateurs.pseudo 
                FROM recettes 
                JOIN utilisateurs ON recettes.id_utilisateur = utilisateurs.id 
                WHERE recettes.id = :id";
        
        $requete = $this->pdo->prepare($sql);
        $requete->execute([':id' => $id]);
        
        return $requete->fetch();
    }
    
    /**
     * Rechercher des recettes par mot cle
     * @param string $motCle Le mot cle a rechercher
     * @return array Liste des recettes correspondantes
     */
    public function rechercher($motCle) {
        $sql = "SELECT recettes.*, utilisateurs.pseudo 
                FROM recettes 
                JOIN utilisateurs ON recettes.id_utilisateur = utilisateurs.id 
                WHERE recettes.titre LIKE :mot_cle 
                   OR recettes.description LIKE :mot_cle 
                   OR recettes.ingredients LIKE :mot_cle 
                ORDER BY recettes.date_creation DESC";
        
        $requete = $this->pdo->prepare($sql);
        $requete->execute([':mot_cle' => '%' . $motCle . '%']);
        
        return $requete->fetchAll();
    }
    
    /**
     * Recuperer les recettes d'un utilisateur
     * @param int $idUtilisateur L'ID de l'utilisateur
     * @return array Liste des recettes de l'utilisateur
     */
    public function recupererParUtilisateur($idUtilisateur) {
        $sql = "SELECT * FROM recettes WHERE id_utilisateur = :id_utilisateur ORDER BY date_creation DESC";
        
        $requete = $this->pdo->prepare($sql);
        $requete->execute([':id_utilisateur' => $idUtilisateur]);
        
        return $requete->fetchAll();
    }
    
    /**
     * Supprimer une recette
     * @param int $id L'ID de la recette
     * @return bool True si la suppression a reussi
     */
    public function supprimer($id) {
        $sql = "DELETE FROM recettes WHERE id = :id";
        $requete = $this->pdo->prepare($sql);
        
        return $requete->execute([':id' => $id]);
    }
}
?>
