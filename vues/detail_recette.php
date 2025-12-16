<?php
/**
 * Vue du detail d'une recette
 */
?>

<?php require 'vues/entete.php'; ?>

<div class="max-w-4xl mx-auto">
    <!-- En-tete de la recette -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        
        <!-- Image de la recette -->
        <div class="h-64 md:h-96 bg-gray-200 flex items-center justify-center">
            <?php if (!empty($recette['image'])): ?>
                <img 
                    src="uploads/<?php echo htmlspecialchars($recette['image']); ?>" 
                    alt="<?php echo htmlspecialchars($recette['titre']); ?>"
                    class="w-full h-full object-cover"
                >
            <?php else: ?>
                <span class="text-9xl">🍽️</span>
            <?php endif; ?>
        </div>
        
        <!-- Informations de la recette -->
        <div class="p-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-4">
                <?php echo htmlspecialchars($recette['titre']); ?>
            </h1>
            
            <p class="text-gray-600 mb-4">
                <?php echo $textes['recette']['par']; ?> 
                <span class="font-medium"><?php echo htmlspecialchars($recette['pseudo']); ?></span>
                <?php echo $textes['recette']['le']; ?> 
                <?php echo date('d/m/Y', strtotime($recette['date_creation'])); ?>
            </p>
            
            <!-- Note moyenne -->
            <div class="flex items-center mb-4">
                <span class="text-gray-700 mr-2"><?php echo $textes['recette']['note_moyenne']; ?> :</span>
                <?php if ($noteMoyenne): ?>
                    <span class="text-yellow-500 text-xl">
                        <?php 
                        $moyenne = round($noteMoyenne['moyenne']);
                        for ($i = 1; $i <= 5; $i++) {
                            echo ($i <= $moyenne) ? '★' : '☆';
                        }
                        ?>
                    </span>
                    <span class="text-gray-600 ml-2">
                        (<?php echo $noteMoyenne['moyenne']; ?>/5 - <?php echo $noteMoyenne['nombre']; ?> avis)
                    </span>
                <?php else: ?>
                    <span class="text-gray-400"><?php echo $textes['recette']['aucune_note']; ?></span>
                <?php endif; ?>
            </div>
            
            <!-- Boutons d'action (favori) -->
            <?php if ($estConnecte): ?>
                <div class="flex space-x-4">
                    <?php if ($estFavori): ?>
                        <a 
                            href="index.php?page=supprimer_favori&id=<?php echo $recette['id']; ?>" 
                            class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition-colors"
                        >
                            ❤️ <?php echo $textes['recette']['retirer_favoris']; ?>
                        </a>
                    <?php else: ?>
                        <a 
                            href="index.php?page=ajouter_favori&id=<?php echo $recette['id']; ?>" 
                            class="bg-pink-500 text-white px-4 py-2 rounded hover:bg-pink-600 transition-colors"
                        >
                            🤍 <?php echo $textes['recette']['ajouter_favoris']; ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Description -->
    <?php if (!empty($recette['description'])): ?>
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4"><?php echo $textes['formulaire']['description']; ?></h2>
            <p class="text-gray-700 leading-relaxed">
                <?php echo nl2br(htmlspecialchars($recette['description'])); ?>
            </p>
        </div>
    <?php endif; ?>
    
    <!-- Ingredients -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">🥕 <?php echo $textes['recette']['ingredients']; ?></h2>
        <div class="text-gray-700 leading-relaxed">
            <?php echo nl2br(htmlspecialchars($recette['ingredients'])); ?>
        </div>
    </div>
    
    <!-- Etapes de preparation -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">👨‍🍳 <?php echo $textes['recette']['preparation']; ?></h2>
        <div class="text-gray-700 leading-relaxed">
            <?php echo nl2br(htmlspecialchars($recette['etapes'])); ?>
        </div>
    </div>
    
    <!-- Formulaire de notation (pour utilisateurs connectes) -->
    <?php if ($estConnecte): ?>
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4"><?php echo $textes['recette']['noter']; ?></h2>
            
            <form action="index.php?page=noter_recette" method="POST" class="flex items-center space-x-4">
                <input type="hidden" name="id_recette" value="<?php echo $recette['id']; ?>">
                
                <label for="note" class="text-gray-700"><?php echo $textes['recette']['votre_note']; ?> :</label>
                
                <select 
                    name="note" 
                    id="note" 
                    class="border border-gray-300 rounded px-4 py-2 focus:outline-none focus:border-orange-500"
                >
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($noteUtilisateur == $i) ? 'selected' : ''; ?>>
                            <?php echo $i; ?> <?php echo str_repeat('★', $i); ?>
                        </option>
                    <?php endfor; ?>
                </select>
                
                <button 
                    type="submit" 
                    class="bg-orange-500 text-white px-6 py-2 rounded hover:bg-orange-600 transition-colors"
                >
                    <?php echo $textes['formulaire']['enregistrer']; ?>
                </button>
                
                <?php if ($noteUtilisateur): ?>
                    <span class="text-green-600">
                        (Vous avez deja note cette recette : <?php echo $noteUtilisateur; ?>/5)
                    </span>
                <?php endif; ?>
            </form>
        </div>
    <?php else: ?>
        <div class="bg-gray-100 rounded-lg p-6 mb-6 text-center">
            <p class="text-gray-600">
                <a href="index.php?page=connexion" class="text-orange-500 hover:text-orange-600">
                    Connectez-vous
                </a> 
                pour noter cette recette et l'ajouter a vos favoris.
            </p>
        </div>
    <?php endif; ?>
    
    <!-- Bouton retour -->
    <div class="text-center">
        <a 
            href="index.php?page=recettes" 
            class="inline-block bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 transition-colors"
        >
            ← Retour aux recettes
        </a>
    </div>
</div>

<?php require 'vues/pied_de_page.php'; ?>
