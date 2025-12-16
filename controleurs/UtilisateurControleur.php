<?php
/**
 * Controleur Utilisateur
 * Gere les actions liees aux utilisateurs (connexion, inscription, deconnexion)
 */

require_once 'modeles/Utilisateur.php';

class UtilisateurControleur {
    
    // Connexion a la base de donnees
    private $pdo;
    
    // Textes de l'application
    private $textes;
    
    // Modele Utilisateur
    private $utilisateurModele;
    
    /**
     * Constructeur
     */
    public function __construct($pdo, $textes) {
        $this->pdo = $pdo;
        $this->textes = $textes;
        $this->utilisateurModele = new Utilisateur($pdo);
    }
    
    /**
     * Afficher la page de connexion
     */
    public function afficherConnexion() {
        $textes = $this->textes;
        $message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
        $typeMessage = isset($_SESSION['type_message']) ? $_SESSION['type_message'] : '';
        
        // Effacer le message apres l'avoir recupere
        unset($_SESSION['message']);
        unset($_SESSION['type_message']);
        
        // Charger la vue
        require 'vues/connexion.php';
    }
    
    /**
     * Afficher la page d'inscription
     */
    public function afficherInscription() {
        $textes = $this->textes;
        $message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
        $typeMessage = isset($_SESSION['type_message']) ? $_SESSION['type_message'] : '';
        
        // Effacer le message apres l'avoir recupere
        unset($_SESSION['message']);
        unset($_SESSION['type_message']);
        
        // Charger la vue
        require 'vues/inscription.php';
    }
    
    /**
     * Traiter la soumission du formulaire de connexion
     */
    public function traiterConnexion() {
        // Verification que les donnees sont envoyees
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=connexion');
            exit;
        }
        
        // Recuperation des donnees du formulaire
        $pseudo = isset($_POST['pseudo']) ? trim($_POST['pseudo']) : '';
        $motDePasse = isset($_POST['mot_de_passe']) ? $_POST['mot_de_passe'] : '';
        
        // Verification des champs
        if (empty($pseudo) || empty($motDePasse)) {
            $_SESSION['message'] = $this->textes['messages']['champs_obligatoires'];
            $_SESSION['type_message'] = 'erreur';
            header('Location: index.php?page=connexion');
            exit;
        }
        
        // Recherche de l'utilisateur
        $utilisateur = $this->utilisateurModele->trouverParPseudo($pseudo);
        
        // Verification du mot de passe
        if ($utilisateur && $this->utilisateurModele->verifierMotDePasse($motDePasse, $utilisateur['mot_de_passe'])) {
            // Connexion reussie - enregistrement en session
            $_SESSION['utilisateur_id'] = $utilisateur['id'];
            $_SESSION['utilisateur_pseudo'] = $utilisateur['pseudo'];
            $_SESSION['message'] = $this->textes['messages']['connexion_reussie'];
            $_SESSION['type_message'] = 'succes';
            
            header('Location: index.php?page=accueil');
            exit;
        } else {
            // Echec de la connexion
            $_SESSION['message'] = $this->textes['messages']['erreur_connexion'];
            $_SESSION['type_message'] = 'erreur';
            
            header('Location: index.php?page=connexion');
            exit;
        }
    }
    
    /**
     * Traiter la soumission du formulaire d'inscription
     */
    public function traiterInscription() {
        // Verification que les donnees sont envoyees
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=inscription');
            exit;
        }
        
        // Recuperation des donnees du formulaire
        $pseudo = isset($_POST['pseudo']) ? trim($_POST['pseudo']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $motDePasse = isset($_POST['mot_de_passe']) ? $_POST['mot_de_passe'] : '';
        $confirmerMotDePasse = isset($_POST['confirmer_mot_de_passe']) ? $_POST['confirmer_mot_de_passe'] : '';
        
        // Verification des champs obligatoires
        if (empty($pseudo) || empty($email) || empty($motDePasse) || empty($confirmerMotDePasse)) {
            $_SESSION['message'] = $this->textes['messages']['champs_obligatoires'];
            $_SESSION['type_message'] = 'erreur';
            header('Location: index.php?page=inscription');
            exit;
        }
        
        // Verification que les mots de passe correspondent
        if ($motDePasse !== $confirmerMotDePasse) {
            $_SESSION['message'] = $this->textes['messages']['mots_de_passe_differents'];
            $_SESSION['type_message'] = 'erreur';
            header('Location: index.php?page=inscription');
            exit;
        }
        
        // Verification que le pseudo n'existe pas deja
        if ($this->utilisateurModele->pseudoExiste($pseudo)) {
            $_SESSION['message'] = $this->textes['messages']['pseudo_existe'];
            $_SESSION['type_message'] = 'erreur';
            header('Location: index.php?page=inscription');
            exit;
        }
        
        // Verification que l'email n'existe pas deja
        if ($this->utilisateurModele->emailExiste($email)) {
            $_SESSION['message'] = $this->textes['messages']['email_existe'];
            $_SESSION['type_message'] = 'erreur';
            header('Location: index.php?page=inscription');
            exit;
        }
        
        // Creation de l'utilisateur
        $resultat = $this->utilisateurModele->creer($pseudo, $email, $motDePasse);
        
        if ($resultat) {
            $_SESSION['message'] = $this->textes['messages']['inscription_reussie'];
            $_SESSION['type_message'] = 'succes';
            header('Location: index.php?page=connexion');
            exit;
        } else {
            $_SESSION['message'] = $this->textes['messages']['erreur_inscription'];
            $_SESSION['type_message'] = 'erreur';
            header('Location: index.php?page=inscription');
            exit;
        }
    }
    
    /**
     * Deconnecter l'utilisateur
     */
    public function deconnecter() {
        // Destruction de la session
        unset($_SESSION['utilisateur_id']);
        unset($_SESSION['utilisateur_pseudo']);
        
        $_SESSION['message'] = $this->textes['messages']['deconnexion_reussie'];
        $_SESSION['type_message'] = 'succes';
        
        header('Location: index.php?page=accueil');
        exit;
    }
    
    /**
     * Verifier si un utilisateur est connecte
     * @return bool True si connecte
     */
    public static function estConnecte() {
        return isset($_SESSION['utilisateur_id']);
    }
    
    /**
     * Recuperer l'ID de l'utilisateur connecte
     * @return int|null L'ID ou null
     */
    public static function getIdUtilisateur() {
        return isset($_SESSION['utilisateur_id']) ? $_SESSION['utilisateur_id'] : null;
    }
    
    /**
     * Recuperer le pseudo de l'utilisateur connecte
     * @return string|null Le pseudo ou null
     */
    public static function getPseudoUtilisateur() {
        return isset($_SESSION['utilisateur_pseudo']) ? $_SESSION['utilisateur_pseudo'] : null;
    }
}
?>
