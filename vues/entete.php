<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $textes['site']['titre']; ?></title>
   
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Style pour le menu mobile */
        #menu-mobile {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        #menu-mobile.ouvert {
            max-height: 500px;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    
    <!-- Barre de navigation -->
    <nav class="bg-orange-500 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                
                <!-- Logo / Nom du site -->
                <a href="index.php" class="text-xl md:text-2xl font-bold">
                    🍳 <span class="hidden sm:inline"><?php echo $textes['site']['titre']; ?></span>
                    <span class="sm:hidden">Recettes</span>
                </a>
                
                <!-- Bouton menu hamburger (mobile) -->
                <button 
                    id="bouton-menu" 
                    class="md:hidden text-white focus:outline-none"
                    onclick="basculerMenu()"
                >
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                
                <!-- Menu de navigation (desktop) -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="index.php?page=accueil" class="hover:text-orange-200">
                        <?php echo $textes['navigation']['accueil']; ?>
                    </a>
                    <a href="index.php?page=recettes" class="hover:text-orange-200">
                        <?php echo $textes['navigation']['recettes']; ?>
                    </a>
                    
                    <?php if (isset($_SESSION['utilisateur_id'])): ?>
                        <!-- Menu pour utilisateur connecte -->
                        <a href="index.php?page=ajouter_recette" class="hover:text-orange-200">
                            <?php echo $textes['navigation']['ajouter_recette']; ?>
                        </a>
                        <a href="index.php?page=favoris" class="hover:text-orange-200">
                            <?php echo $textes['navigation']['mes_favoris']; ?>
                        </a>
                        <span class="text-orange-200">
                            <?php echo $textes['navigation']['bienvenue']; ?>, <?php echo htmlspecialchars($_SESSION['utilisateur_pseudo']); ?>
                        </span>
                        <a href="index.php?page=deconnexion" class="bg-orange-600 px-4 py-2 rounded hover:bg-orange-700">
                            <?php echo $textes['navigation']['deconnexion']; ?>
                        </a>
                    <?php else: ?>
                        <!-- Menu pour visiteur -->
                        <a href="index.php?page=connexion" class="hover:text-orange-200">
                            <?php echo $textes['navigation']['connexion']; ?>
                        </a>
                        <a href="index.php?page=inscription" class="bg-orange-600 px-4 py-2 rounded hover:bg-orange-700">
                            <?php echo $textes['navigation']['inscription']; ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Menu mobile (cache par defaut) -->
            <div id="menu-mobile" class="md:hidden">
                <div class="flex flex-col space-y-3 pb-4">
                    <a href="index.php?page=accueil" class="hover:text-orange-200 py-2 border-b border-orange-400">
                        <?php echo $textes['navigation']['accueil']; ?>
                    </a>
                    <a href="index.php?page=recettes" class="hover:text-orange-200 py-2 border-b border-orange-400">
                        <?php echo $textes['navigation']['recettes']; ?>
                    </a>
                    
                    <?php if (isset($_SESSION['utilisateur_id'])): ?>
                        <!-- Menu mobile pour utilisateur connecte -->
                        <a href="index.php?page=ajouter_recette" class="hover:text-orange-200 py-2 border-b border-orange-400">
                            <?php echo $textes['navigation']['ajouter_recette']; ?>
                        </a>
                        <a href="index.php?page=favoris" class="hover:text-orange-200 py-2 border-b border-orange-400">
                            <?php echo $textes['navigation']['mes_favoris']; ?>
                        </a>
                        <span class="text-orange-200 py-2">
                            <?php echo $textes['navigation']['bienvenue']; ?>, <?php echo htmlspecialchars($_SESSION['utilisateur_pseudo']); ?>
                        </span>
                        <a href="index.php?page=deconnexion" class="bg-orange-600 px-4 py-2 rounded hover:bg-orange-700 text-center">
                            <?php echo $textes['navigation']['deconnexion']; ?>
                        </a>
                    <?php else: ?>
                        <!-- Menu mobile pour visiteur -->
                        <a href="index.php?page=connexion" class="hover:text-orange-200 py-2 border-b border-orange-400">
                            <?php echo $textes['navigation']['connexion']; ?>
                        </a>
                        <a href="index.php?page=inscription" class="bg-orange-600 px-4 py-2 rounded hover:bg-orange-700 text-center">
                            <?php echo $textes['navigation']['inscription']; ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Barre de recherche -->
            <div class="pb-4">
                <form action="index.php" method="GET" class="flex">
                    <input type="hidden" name="page" value="recherche">
                    <input 
                        type="text" 
                        name="mot_cle" 
                        placeholder="<?php echo $textes['formulaire']['mot_cle']; ?>"
                        class="flex-grow px-4 py-2 rounded-l text-gray-800 focus:outline-none text-sm md:text-base"
                    >
                    <button type="submit" class="bg-orange-600 px-4 md:px-6 py-2 rounded-r hover:bg-orange-700 text-sm md:text-base">
                        <?php echo $textes['formulaire']['rechercher']; ?>
                    </button>
                </form>
            </div>
        </div>
    </nav>
    
    <!-- Script pour le menu mobile -->
    <script>
        // Fonction pour ouvrir/fermer le menu mobile
        function basculerMenu() {
            var menu = document.getElementById('menu-mobile');
            menu.classList.toggle('ouvert');
        }
    </script>
    
    <!-- Messages flash -->
    <?php if (isset($message) && !empty($message)): ?>
        <div class="container mx-auto px-4 mt-4">
            <?php 
            // Choisir la couleur selon le type de message
            $classeCouleur = ($typeMessage === 'succes') ? 'bg-green-100 text-green-700 border-green-400' : 'bg-red-100 text-red-700 border-red-400';
            ?>
            <div class="<?php echo $classeCouleur; ?> border px-4 py-3 rounded">
                <?php echo htmlspecialchars($message); ?>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Contenu principal -->
    <main class="container mx-auto px-4 py-8">
