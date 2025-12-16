<?php
/**
 * Controleur Recette
 * Gere les actions liees aux recettes
 */

require_once 'modeles/Recette.php';
require_once 'modeles/Note.php';
require_once 'modeles/Favori.php';

class RecetteControleur {
    
    // Connexion a la base de donnees
    private $pdo;
    
    // Textes de l'application
    private $textes;
    
    // Modeles
    private $recetteModele;
    private $noteModele;
    private $favoriModele;
    
    /**
     * Constructeur
     */
    public function __construct($pdo, $textes) {
        $this->pdo = $pdo;
        $this->textes = $textes;
        $this->recetteModele = new Recette($pdo);
        $this->noteModele = new Note($pdo);
        $this->favoriModele = new Favori($pdo);
    }
    
    /**
     * Afficher la page d'accueil avec les dernieres recettes
     */
    public function afficherAccueil() {
        $textes = $this->textes;
        
        // Recuperer les 6 dernieres recettes
        $recettes = $this->recetteModele->recupererDernieres(6);
        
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
        require 'vues/accueil.php';
    }
    
    /**
     * Afficher la liste de toutes les recettes
     */
    public function afficherListe() {
        $textes = $this->textes;
        
        // Recuperer toutes les recettes
        $recettes = $this->recetteModele->recupererTout();
        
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
        require 'vues/liste_recettes.php';
    }
    
    /**
     * Afficher le detail d'une recette
     * @param int $id L'ID de la recette
     */
    public function afficherDetail($id) {
        $textes = $this->textes;
        
        // Recuperer la recette
        $recette = $this->recetteModele->trouverParId($id);
        
        // Si la recette n'existe pas, rediriger vers l'accueil
        if (!$recette) {
            header('Location: index.php?page=accueil');
            exit;
        }
        
        // Recuperer la note moyenne
        $noteMoyenne = $this->noteModele->recupererMoyenne($id);
        
        // Verifier si l'utilisateur est connecte
        $estConnecte = isset($_SESSION['utilisateur_id']);
        $noteUtilisateur = null;
        $estFavori = false;
        
        if ($estConnecte) {
            $idUtilisateur = $_SESSION['utilisateur_id'];
            
            // Recuperer la note de l'utilisateur
            $noteUtilisateur = $this->noteModele->recupererNoteUtilisateur($id, $idUtilisateur);
            
            // Verifier si la recette est en favori
            $estFavori = $this->favoriModele->existe($idUtilisateur, $id);
        }
        
        // Recuperer les messages de session
        $message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
        $typeMessage = isset($_SESSION['type_message']) ? $_SESSION['type_message'] : '';
        unset($_SESSION['message']);
        unset($_SESSION['type_message']);
        
        // Charger la vue
        require 'vues/detail_recette.php';
    }
    
    /**
     * Afficher le formulaire d'ajout de recette
     */
    public function afficherFormulaire() {
        $textes = $this->textes;
        
        // Verifier que l'utilisateur est connecte
        if (!isset($_SESSION['utilisateur_id'])) {
            $_SESSION['message'] = $this->textes['messages']['connexion_requise'];
            $_SESSION['type_message'] = 'erreur';
            header('Location: index.php?page=connexion');
            exit;
        }
        
        // Recuperer les messages de session
        $message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
        $typeMessage = isset($_SESSION['type_message']) ? $_SESSION['type_message'] : '';
        unset($_SESSION['message']);
        unset($_SESSION['type_message']);
        
        // Charger la vue
        require 'vues/ajouter_recette.php';
    }
    
    /**
     * Traiter l'ajout d'une nouvelle recette
     */
    public function traiterAjout() {
        // Verifier que l'utilisateur est connecte
        if (!isset($_SESSION['utilisateur_id'])) {
            $_SESSION['message'] = $this->textes['messages']['connexion_requise'];
            $_SESSION['type_message'] = 'erreur';
            header('Location: index.php?page=connexion');
            exit;
        }
        
        // Verification que les donnees sont envoyees
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=ajouter_recette');
            exit;
        }
        
        // Recuperation des donnees du formulaire
        $titre = isset($_POST['titre']) ? trim($_POST['titre']) : '';
        $description = isset($_POST['description']) ? trim($_POST['description']) : '';
        $ingredients = isset($_POST['ingredients']) ? trim($_POST['ingredients']) : '';
        $etapes = isset($_POST['etapes']) ? trim($_POST['etapes']) : '';
        $idUtilisateur = $_SESSION['utilisateur_id'];
        
        // Verification des champs obligatoires
        if (empty($titre) || empty($ingredients) || empty($etapes)) {
            $_SESSION['message'] = $this->textes['messages']['champs_obligatoires'];
            $_SESSION['type_message'] = 'erreur';
            header('Location: index.php?page=ajouter_recette');
            exit;
        }
        
        // Gestion de l'upload d'image
        $nomImage = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $nomImage = $this->traiterUploadImage($_FILES['image']);
        }
        
        // Creation de la recette
        $resultat = $this->recetteModele->creer($idUtilisateur, $titre, $description, $ingredients, $etapes, $nomImage);
        
        if ($resultat) {
            $_SESSION['message'] = $this->textes['messages']['recette_ajoutee'];
            $_SESSION['type_message'] = 'succes';
            header('Location: index.php?page=recettes');
            exit;
        } else {
            $_SESSION['message'] = $this->textes['messages']['erreur_generale'];
            $_SESSION['type_message'] = 'erreur';
            header('Location: index.php?page=ajouter_recette');
            exit;
        }
    }
    
    /**
     * Traiter l'upload d'une image
     * @param array $fichier Le fichier uploade
     * @return string|null Le nom du fichier ou null
     */
    private function traiterUploadImage($fichier) {
        // Dossier de destination
        $dossierUpload = 'uploads/';
        
        // Creer le dossier s'il n'existe pas
        if (!file_exists($dossierUpload)) {
            mkdir($dossierUpload, 0777, true);
        }
        
        // Generer un nom unique pour le fichier
        $extension = pathinfo($fichier['name'], PATHINFO_EXTENSION);
        $nomFichier = uniqid('recette_') . '.' . $extension;
        $cheminDestination = $dossierUpload . $nomFichier;
        
        // Verification du type de fichier (images seulement)
        $typesAutorises = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($fichier['type'], $typesAutorises)) {
            return null;
        }
        
        // Deplacer le fichier
        if (move_uploaded_file($fichier['tmp_name'], $cheminDestination)) {
            return $nomFichier;
        }
        
        return null;
    }
    
    /**
     * Traiter la notation d'une recette
     */
    public function traiterNote() {
        // Verifier que l'utilisateur est connecte
        if (!isset($_SESSION['utilisateur_id'])) {
            $_SESSION['message'] = $this->textes['messages']['connexion_requise'];
            $_SESSION['type_message'] = 'erreur';
            header('Location: index.php?page=connexion');
            exit;
        }
        
        // Verification que les donnees sont envoyees
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=recettes');
            exit;
        }
        
        // Recuperation des donnees
        $idRecette = isset($_POST['id_recette']) ? (int)$_POST['id_recette'] : 0;
        $note = isset($_POST['note']) ? (int)$_POST['note'] : 0;
        $idUtilisateur = $_SESSION['utilisateur_id'];
        
        // Enregistrer la note
        $resultat = $this->noteModele->noter($idRecette, $idUtilisateur, $note);
        
        if ($resultat) {
            $_SESSION['message'] = $this->textes['messages']['note_enregistree'];
            $_SESSION['type_message'] = 'succes';
        } else {
            $_SESSION['message'] = $this->textes['messages']['erreur_generale'];
            $_SESSION['type_message'] = 'erreur';
        }
        
        header('Location: index.php?page=recette&id=' . $idRecette);
        exit;
    }
    
    /**
     * Rechercher des recettes par mot cle
     */
    public function rechercher() {
        $textes = $this->textes;
        
        // Recuperer le mot cle
        $motCle = isset($_GET['mot_cle']) ? trim($_GET['mot_cle']) : '';
        
        // Rechercher les recettes
        $recettes = [];
        if (!empty($motCle)) {
            $recettes = $this->recetteModele->rechercher($motCle);
            
            // Ajouter la note moyenne a chaque recette
            foreach ($recettes as &$recette) {
                $recette['note_moyenne'] = $this->noteModele->recupererMoyenne($recette['id']);
            }
        }
        
        // Recuperer les messages de session
        $message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
        $typeMessage = isset($_SESSION['type_message']) ? $_SESSION['type_message'] : '';
        unset($_SESSION['message']);
        unset($_SESSION['type_message']);
        
        // Charger la vue
        require 'vues/recherche.php';
    }
}
?>
