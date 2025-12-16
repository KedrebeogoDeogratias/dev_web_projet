<?php
/**
 * Vue de la page d'inscription
 */
?>

<?php require 'vues/entete.php'; ?>

<div class="max-w-md mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">
            <?php echo $textes['navigation']['inscription']; ?>
        </h1>
        
        <form action="index.php?page=traiter_inscription" method="POST">
            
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
            
            <!-- Champ email -->
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-medium mb-2">
                    <?php echo $textes['formulaire']['email']; ?>
                </label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                >
            </div>
            
            <!-- Champ mot de passe -->
            <div class="mb-4">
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
            
            <!-- Champ confirmation mot de passe -->
            <div class="mb-6">
                <label for="confirmer_mot_de_passe" class="block text-gray-700 font-medium mb-2">
                    <?php echo $textes['formulaire']['confirmer_mot_de_passe']; ?>
                </label>
                <input 
                    type="password" 
                    id="confirmer_mot_de_passe" 
                    name="confirmer_mot_de_passe" 
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                >
            </div>
            
            <!-- Bouton d'inscription -->
            <button 
                type="submit" 
                class="w-full bg-orange-500 text-white py-3 rounded font-medium hover:bg-orange-600 transition-colors"
            >
                <?php echo $textes['formulaire']['sinscrire']; ?>
            </button>
        </form>
        
        <!-- Lien vers connexion -->
        <p class="text-center text-gray-600 mt-6">
            Deja un compte ? 
            <a href="index.php?page=connexion" class="text-orange-500 hover:text-orange-600">
                <?php echo $textes['navigation']['connexion']; ?>
            </a>
        </p>
    </div>
</div>

<?php require 'vues/pied_de_page.php'; ?>
