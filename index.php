<?php
/**
 * Point d'entree principal du site de recettes
 * Gere le routage simple base sur $_GET['page']
 */


session_start();

// Chargement de la configuration de la base de donnees
require_once 'config/connexion.php';

// Chargement des textes en francais depuis le fichier JSON
$cheminLangue = 'lang/fr.json';
$textes = json_decode(file_get_contents($cheminLangue), true);

// Chargement des controleurs
require_once 'controleurs/UtilisateurControleur.php';
require_once 'controleurs/RecetteControleur.php';
require_once 'controleurs/FavoriControleur.php';

// Recuperation de la page demandee (par defaut: accueil)
$page = isset($_GET['page']) ? $_GET['page'] : 'accueil';

// Recuperation de l'action demandee (par defaut: aucune)
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Instanciation des controleurs
$utilisateurControleur = new UtilisateurControleur($pdo, $textes);
$recetteControleur = new RecetteControleur($pdo, $textes);
$favoriControleur = new FavoriControleur($pdo, $textes);


switch ($page) {
    
  
    case 'connexion':
        $utilisateurControleur->afficherConnexion();
        break;
    
    case 'inscription':
        $utilisateurControleur->afficherInscription();
        break;
    
    case 'traiter_connexion':
        $utilisateurControleur->traiterConnexion();
        break;
    
    case 'traiter_inscription':
        $utilisateurControleur->traiterInscription();
        break;
    
    case 'deconnexion':
        $utilisateurControleur->deconnecter();
        break;

    case 'recettes':
        $recetteControleur->afficherListe();
        break;
    
    case 'recette':
        $idRecette = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $recetteControleur->afficherDetail($idRecette);
        break;
    
    case 'ajouter_recette':
        $recetteControleur->afficherFormulaire();
        break;
    
    case 'traiter_ajout_recette':
        $recetteControleur->traiterAjout();
        break;
    
    case 'noter_recette':
        $recetteControleur->traiterNote();
        break;
    
    case 'recherche':
        $recetteControleur->rechercher();
        break;
    
 
    case 'favoris':
        $favoriControleur->afficherFavoris();
        break;
    
    case 'ajouter_favori':
        $idRecette = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $favoriControleur->ajouterFavori($idRecette);
        break;
    
    case 'supprimer_favori':
        $idRecette = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $favoriControleur->supprimerFavori($idRecette);
        break;
    
    // Page d'accueil par defaut
    case 'accueil':
    default:
        $recetteControleur->afficherAccueil();
        break;
}
?>
