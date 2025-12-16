<?php
/**
 * Vue de la page des favoris
 */
?>

<?php require 'vues/entete.php'; ?>

<h1 class="text-3xl font-bold text-gray-800 mb-6">❤️ <?php echo $textes['favoris']['titre']; ?></h1>

<?php if (empty($recettes)): ?>
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <p class="text-gray-600 mb-4"><?php echo $textes['favoris']['aucun_favori']; ?></p>
        <a 
            href="index.php?page=recettes" 
            class="inline-block bg-orange-500 text-white px-6 py-2 rounded hover:bg-orange-600 transition-colors"
        >
            <?php echo $textes['favoris']['decouvrir']; ?>
        </a>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($recettes as $recette): ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                <!-- Image de la recette -->
                <div class="h-48 bg-gray-200 flex items-center justify-center">
                    <?php if (!empty($recette['image'])): ?>
                        <img 
                            src="uploads/<?php echo htmlspecialchars($recette['image']); ?>" 
                            alt="<?php echo htmlspecialchars($recette['titre']); ?>"
                            class="w-full h-full object-cover"
                        >
                    <?php else: ?>
                        <span class="text-6xl">🍽️</span>
                    <?php endif; ?>
                </div>
                
                <!-- Contenu de la carte -->
                <div class="p-4">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">
                        <?php echo htmlspecialchars($recette['titre']); ?>
                    </h3>
                    
                    <p class="text-gray-600 text-sm mb-3">
                        <?php echo $textes['recette']['par']; ?> 
                        <span class="font-medium"><?php echo htmlspecialchars($recette['pseudo']); ?></span>
                    </p>
                    
                    <!-- Note moyenne -->
                    <div class="flex items-center mb-3">
                        <?php if ($recette['note_moyenne']): ?>
                            <span class="text-yellow-500">
                                <?php 
                                $moyenne = round($recette['note_moyenne']['moyenne']);
                                for ($i = 1; $i <= 5; $i++) {
                                    echo ($i <= $moyenne) ? '★' : '☆';
                                }
                                ?>
                            </span>
                            <span class="text-gray-500 text-sm ml-2">
                                (<?php echo $recette['note_moyenne']['moyenne']; ?>/5)
                            </span>
                        <?php else: ?>
                            <span class="text-gray-400 text-sm"><?php echo $textes['recette']['aucune_note']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Boutons -->
                    <div class="flex space-x-2">
                        <a 
                            href="index.php?page=recette&id=<?php echo $recette['id']; ?>" 
                            class="flex-grow text-center bg-orange-500 text-white py-2 rounded hover:bg-orange-600 transition-colors"
                        >
                            <?php echo $textes['recette']['voir_recette']; ?>
                        </a>
                        <a 
                            href="index.php?page=supprimer_favori&id=<?php echo $recette['id']; ?>&depuis=favoris" 
                            class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition-colors"
                            title="<?php echo $textes['recette']['retirer_favoris']; ?>"
                        >
                            ❌
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require 'vues/pied_de_page.php'; ?>
