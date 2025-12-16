<?php
/**
 * Vue de la page de connexion
 */
?>

<?php require 'vues/entete.php'; ?>

<div class="max-w-md mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">
            <?php echo $textes['navigation']['connexion']; ?>
        </h1>
        
        <form action="index.php?page=traiter_connexion" method="POST">
            
            <!-- Champ pseudo -->
            <div class="mb-4">
                <label for="pseudo" class="block text-gray-700 font-medium mb-2">
                    <?php echo $textes['formulaire']['pseudo']; ?>
                </label>
                <input 
                    type="text" 
                    id="pseudo" 
                    name="pseudo" 
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                >
            </div>
            
            <!-- Champ mot de passe -->
            <div class="mb-6">
                <label for="mot_de_passe" class="block text-gray-700 font-medium mb-2">
                    <?php echo $textes['formulaire']['mot_de_passe']; ?>
                </label>
                <input 
                    type="password" 
                    id="mot_de_passe" 
                    name="mot_de_passe" 
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                >
            </div>
            
            <!-- Bouton de connexion -->
            <button 
                type="submit" 
                class="w-full bg-orange-500 text-white py-3 rounded font-medium hover:bg-orange-600 transition-colors"
            >
                <?php echo $textes['formulaire']['se_connecter']; ?>
            </button>
        </form>
        
        <!-- Lien vers inscription -->
        <p class="text-center text-gray-600 mt-6">
            Pas encore de compte ? 
            <a href="index.php?page=inscription" class="text-orange-500 hover:text-orange-600">
                <?php echo $textes['navigation']['inscription']; ?>
            </a>
        </p>
    </div>
</div>

<?php require 'vues/pied_de_page.php'; ?>
