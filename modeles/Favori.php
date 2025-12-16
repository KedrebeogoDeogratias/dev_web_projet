<?php
/**
 * Modele Favori
 * Gere les operations sur la table favoris
 */

class Favori {
    
    // Connexion a la base de donnees
    private $pdo;
    
    /**
     * Constructeur - recoit la connexion PDO
     */
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Ajouter une recette aux favoris
     * @param int $idUtilisateur L'ID de l'utilisateur
     * @param int $idRecette L'ID de la recette
     * @return bool True si l'ajout a reussi
     */
    public function ajouter($idUtilisateur, $idRecette) {
        // Verifier si le favori existe deja
        if ($this->existe($idUtilisateur, $idRecette)) {
            return true; // Deja en favori
        }
        
        $sql = "INSERT INTO favoris (id_utilisateur, id_recette) VALUES (:id_utilisateur, :id_recette)";
        $requete = $this->pdo->prepare($sql);
        
        return $requete->execute([
            ':id_utilisateur' => $idUtilisateur,
            ':id_recette' => $idRecette
        ]);
    }
    
    /**
     * Supprimer une recette des favoris
     * @param int $idUtilisateur L'ID de l'utilisateur
     * @param int $idRecette L'ID de la recette
     * @return bool True si la suppression a reussi
     */
    public function supprimer($idUtilisateur, $idRecette) {
        $sql = "DELETE FROM favoris WHERE id_utilisateur = :id_utilisateur AND id_recette = :id_recette";
        $requete = $this->pdo->prepare($sql);
        
        return $requete->execute([
            ':id_utilisateur' => $idUtilisateur,
            ':id_recette' => $idRecette
        ]);
    }
    
    /**
     * Verifier si une recette est en favori pour un utilisateur
     * @param int $idUtilisateur L'ID de l'utilisateur
     * @param int $idRecette L'ID de la recette
     * @return bool True si la recette est en favori
     */
    public function existe($idUtilisateur, $idRecette) {
        $sql = "SELECT id FROM favoris WHERE id_utilisateur = :id_utilisateur AND id_recette = :id_recette";
        $requete = $this->pdo->prepare($sql);
        $requete->execute([
            ':id_utilisateur' => $idUtilisateur,
            ':id_recette' => $idRecette
        ]);
        
        return $requete->fetch() !== false;
    }
    
    /**
     * Recuperer tous les favoris d'un utilisateur
     * @param int $idUtilisateur L'ID de l'utilisateur
     * @return array Liste des recettes favorites
     */
    public function recupererParUtilisateur($idUtilisateur) {
        $sql = "SELECT recettes.*, utilisateurs.pseudo 
                FROM favoris 
                JOIN recettes ON favoris.id_recette = recettes.id 
                JOIN utilisateurs ON recettes.id_utilisateur = utilisateurs.id 
                WHERE favoris.id_utilisateur = :id_utilisateur 
                ORDER BY favoris.date_ajout DESC";
        
        $requete = $this->pdo->prepare($sql);
        $requete->execute([':id_utilisateur' => $idUtilisateur]);
        
        return $requete->fetchAll();
    }
    
    /**
     * Compter le nombre de favoris d'un utilisateur
     * @param int $idUtilisateur L'ID de l'utilisateur
     * @return int Nombre de favoris
     */
    public function compter($idUtilisateur) {
        $sql = "SELECT COUNT(*) as total FROM favoris WHERE id_utilisateur = :id_utilisateur";
        $requete = $this->pdo->prepare($sql);
        $requete->execute([':id_utilisateur' => $idUtilisateur]);
        
        $resultat = $requete->fetch();
        return $resultat['total'];
    }
}
?>
