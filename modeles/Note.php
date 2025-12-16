<?php
/**
 * Modele Note
 * Gere les operations sur la table notes
 */

class Note {
    
    // Connexion a la base de donnees
    private $pdo;
    
    /**
     * Constructeur - recoit la connexion PDO
     */
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Ajouter ou mettre a jour une note
     * @param int $idRecette L'ID de la recette
     * @param int $idUtilisateur L'ID de l'utilisateur
     * @param int $note La note (1 a 5)
     * @return bool True si l'operation a reussi
     */
    public function noter($idRecette, $idUtilisateur, $note) {
        // Verification que la note est valide
        if ($note < 1 || $note > 5) {
            return false;
        }
        
        // On verifie si l'utilisateur a deja note cette recette
        $noteExistante = $this->recupererNoteUtilisateur($idRecette, $idUtilisateur);
        
        if ($noteExistante) {
            // Mise a jour de la note existante
            $sql = "UPDATE notes SET note = :note, date_notation = NOW() 
                    WHERE id_recette = :id_recette AND id_utilisateur = :id_utilisateur";
        } else {
            // Insertion d'une nouvelle note
            $sql = "INSERT INTO notes (id_recette, id_utilisateur, note) 
                    VALUES (:id_recette, :id_utilisateur, :note)";
        }
        
        $requete = $this->pdo->prepare($sql);
        
        return $requete->execute([
            ':id_recette' => $idRecette,
            ':id_utilisateur' => $idUtilisateur,
            ':note' => $note
        ]);
    }
    
    /**
     * Recuperer la note moyenne d'une recette
     * @param int $idRecette L'ID de la recette
     * @return float|null La moyenne ou null si aucune note
     */
    public function recupererMoyenne($idRecette) {
        $sql = "SELECT AVG(note) as moyenne, COUNT(*) as nombre 
                FROM notes 
                WHERE id_recette = :id_recette";
        
        $requete = $this->pdo->prepare($sql);
        $requete->execute([':id_recette' => $idRecette]);
        
        $resultat = $requete->fetch();
        
        if ($resultat['nombre'] > 0) {
            return [
                'moyenne' => round($resultat['moyenne'], 1),
                'nombre' => $resultat['nombre']
            ];
        }
        
        return null;
    }
    
    /**
     * Recuperer la note d'un utilisateur pour une recette
     * @param int $idRecette L'ID de la recette
     * @param int $idUtilisateur L'ID de l'utilisateur
     * @return int|null La note ou null
     */
    public function recupererNoteUtilisateur($idRecette, $idUtilisateur) {
        $sql = "SELECT note FROM notes 
                WHERE id_recette = :id_recette AND id_utilisateur = :id_utilisateur";
        
        $requete = $this->pdo->prepare($sql);
        $requete->execute([
            ':id_recette' => $idRecette,
            ':id_utilisateur' => $idUtilisateur
        ]);
        
        $resultat = $requete->fetch();
        
        return $resultat ? $resultat['note'] : null;
    }
    
    /**
     * Recuperer toutes les notes d'une recette
     * @param int $idRecette L'ID de la recette
     * @return array Liste des notes
     */
    public function recupererParRecette($idRecette) {
        $sql = "SELECT notes.*, utilisateurs.pseudo 
                FROM notes 
                JOIN utilisateurs ON notes.id_utilisateur = utilisateurs.id 
                WHERE notes.id_recette = :id_recette 
                ORDER BY notes.date_notation DESC";
        
        $requete = $this->pdo->prepare($sql);
        $requete->execute([':id_recette' => $idRecette]);
        
        return $requete->fetchAll();
    }
}
?>
