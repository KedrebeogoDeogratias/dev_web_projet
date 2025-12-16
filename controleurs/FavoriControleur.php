<?php
/**
 * Controleur Favori
 * Gere les actions liees aux favoris
 */

require_once 'modeles/Favori.php';
require_once 'modeles/Note.php';

class FavoriControleur {
    
    // Connexion a la base de donnees
    private $pdo;
    
    // Textes de l'application
    private $textes;
    
    // Modeles
    private $favoriModele;
    private $noteModele;
    
    /**
     * Constructeur
     */
    public function __construct($pdo, $textes) {
        $this->pdo = $pdo;
        $this->textes = $textes;
        $this->favoriModele = new Favori($pdo);
        $this->noteModele = new Note($pdo);
    }
    
    /**
     * Afficher la liste des favoris de l'utilisateur
     */
    public function afficherFavoris() {
        $textes = $this->textes;
        
        // Verifier que l'utilisateur est connecte
        if (!isset($_SESSION['utilisateur_id'])) {
            $_SESSION['message'] = $this->textes['messages']['connexion_requise'];
            $_SESSION['type_message'] = 'erreur';
            header('Location: index.php?page=connexion');
            exit;
        }
        
        $idUtilisateur = $_SESSION['utilisateur_id'];
        
        // Recuperer les favoris
        $recettes = $this->favoriModele->recupererParUtilisateur($idUtilisateur);
        
        // Ajouter la note moyenne a chaque recette
        foreach ($recettes as &$recette) {
            $recette['note_moyenne'] = $this->noteModele->recupererMoyenne($recette['id']);
        }
        
        // Recuperer les messages de session
        $message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
        $typeMessage = isset($_SESSION['type_message']) ? $_SESSION['type_message'] : '';
        unset($_SESSION['message']);
        unset($_SESSION['type_message']);
        
        // Charger la vue
        require 'vues/favoris.php';
    }
    
    /**
     * Ajouter une recette aux favoris
     * @param int $idRecette L'ID de la recette
     */
    public function ajouterFavori($idRecette) {
        // Verifier que l'utilisateur est connecte
        if (!isset($_SESSION['utilisateur_id'])) {
            $_SESSION['message'] = $this->textes['messages']['connexion_requise'];
            $_SESSION['type_message'] = 'erreur';
            header('Location: index.php?page=connexion');
            exit;
        }
        
        $idUtilisateur = $_SESSION['utilisateur_id'];
        
        // Ajouter le favori
        $resultat = $this->favoriModele->ajouter($idUtilisateur, $idRecette);
        
        if ($resultat) {
            $_SESSION['message'] = $this->textes['messages']['favori_ajoute'];
            $_SESSION['type_message'] = 'succes';
        } else {
            $_SESSION['message'] = $this->textes['messages']['erreur_generale'];
            $_SESSION['type_message'] = 'erreur';
        }
        
        // Rediriger vers la page de la recette
        header('Location: index.php?page=recette&id=' . $idRecette);
        exit;
    }
    
    /**
     * Supprimer une recette des favoris
     * @param int $idRecette L'ID de la recette
     */
    public function supprimerFavori($idRecette) {
        // Verifier que l'utilisateur est connecte
        if (!isset($_SESSION['utilisateur_id'])) {
            $_SESSION['message'] = $this->textes['messages']['connexion_requise'];
            $_SESSION['type_message'] = 'erreur';
            header('Location: index.php?page=connexion');
            exit;
        }
        
        $idUtilisateur = $_SESSION['utilisateur_id'];
        
        // Supprimer le favori
        $resultat = $this->favoriModele->supprimer($idUtilisateur, $idRecette);
        
        if ($resultat) {
            $_SESSION['message'] = $this->textes['messages']['favori_supprime'];
            $_SESSION['type_message'] = 'succes';
        } else {
            $_SESSION['message'] = $this->textes['messages']['erreur_generale'];
            $_SESSION['type_message'] = 'erreur';
        }
        
        // Rediriger vers la page precedente (favoris ou detail recette)
        $redirection = isset($_GET['depuis']) && $_GET['depuis'] === 'favoris' 
            ? 'index.php?page=favoris' 
            : 'index.php?page=recette&id=' . $idRecette;
        
        header('Location: ' . $redirection);
        exit;
    }
}
?>
