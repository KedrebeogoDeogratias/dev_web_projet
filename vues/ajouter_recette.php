<?php
/**
 * Vue du formulaire d'ajout de recette
 */
?>

<?php require 'vues/entete.php'; ?>

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">
            🍳 <?php echo $textes['navigation']['ajouter_recette']; ?>
        </h1>
        
        <form action="index.php?page=traiter_ajout_recette" method="POST" enctype="multipart/form-data">
            
            <!-- Champ titre -->
            <div class="mb-4">
                <label for="titre" class="block text-gray-700 font-medium mb-2">
                    <?php echo $textes['formulaire']['titre_recette']; ?> *
                </label>
                <input 
                    type="text" 
                    id="titre" 
                    name="titre" 
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                    placeholder="Ex: Tarte aux pommes maison"
                >
            </div>
            
            <!-- Champ description -->
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-medium mb-2">
                    <?php echo $textes['formulaire']['description']; ?>
                </label>
                <textarea 
                    id="description" 
                    name="description" 
                    rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                    placeholder="Une courte description de votre recette..."
                ></textarea>
            </div>
            
            <!-- Champ ingredients -->
            <div class="mb-4">
                <label for="ingredients" class="block text-gray-700 font-medium mb-2">
                    <?php echo $textes['formulaire']['ingredients']; ?> *
                </label>
                <textarea 
                    id="ingredients" 
                    name="ingredients" 
                    rows="6"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                    placeholder="- 200g de farine&#10;- 3 oeufs&#10;- 100g de sucre&#10;- 1 pincee de sel"
                ></textarea>
                <p class="text-gray-500 text-sm mt-1">Ecrivez un ingredient par ligne</p>
            </div>
            
            <!-- Champ etapes -->
            <div class="mb-4">
                <label for="etapes" class="block text-gray-700 font-medium mb-2">
                    <?php echo $textes['formulaire']['etapes']; ?> *
                </label>
                <textarea 
                    id="etapes" 
                    name="etapes" 
                    rows="8"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                    placeholder="1. Prechauffer le four a 180°C&#10;2. Melanger la farine et le sucre&#10;3. Ajouter les oeufs&#10;4. ..."
                ></textarea>
                <p class="text-gray-500 text-sm mt-1">Decrivez chaque etape de la preparation</p>
            </div>
            
            <!-- Champ image -->
            <div class="mb-6">
                <label for="image" class="block text-gray-700 font-medium mb-2">
                    <?php echo $textes['formulaire']['image']; ?>
                </label>
                <input 
                    type="file" 
                    id="image" 
                    name="image" 
                    accept="image/*"
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-orange-500"
                >
                <p class="text-gray-500 text-sm mt-1">Formats acceptes : JPG, PNG, GIF, WEBP</p>
            </div>
            
            <!-- Bouton d'envoi -->
            <button 
                type="submit" 
                class="w-full bg-orange-500 text-white py-3 rounded font-medium hover:bg-orange-600 transition-colors"
            >
                <?php echo $textes['formulaire']['enregistrer']; ?>
            </button>
        </form>
        
        <p class="text-gray-500 text-sm text-center mt-4">
            * Champs obligatoires
        </p>
    </div>
</div>

<?php require 'vues/pied_de_page.php'; ?>
