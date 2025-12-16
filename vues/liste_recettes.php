<?php
/**
 * Vue de la liste des recettes
 */
?>

<?php require 'vues/entete.php'; ?>

<h1 class="text-3xl font-bold text-gray-800 mb-6"><?php echo $textes['navigation']['recettes']; ?></h1>

<?php if (empty($recettes)): ?>
    <p class="text-gray-600 text-center py-8"><?php echo $textes['recette']['aucune_recette']; ?></p>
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
                        <?php echo $textes['recette']['le']; ?> 
                        <?php echo date('d/m/Y', strtotime($recette['date_creation'])); ?>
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
                                (<?php echo $recette['note_moyenne']['moyenne']; ?>/5 - <?php echo $recette['note_moyenne']['nombre']; ?> avis)
                            </span>
                        <?php else: ?>
                            <span class="text-gray-400 text-sm"><?php echo $textes['recette']['aucune_note']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Description courte -->
                    <?php if (!empty($recette['description'])): ?>
                        <p class="text-gray-600 text-sm mb-4">
                            <?php echo htmlspecialchars(substr($recette['description'], 0, 100)); ?>...
                        </p>
                    <?php endif; ?>
                    
                    <!-- Bouton voir -->
                    <a 
                        href="index.php?page=recette&id=<?php echo $recette['id']; ?>" 
                        class="block text-center bg-orange-500 text-white py-2 rounded hover:bg-orange-600 transition-colors"
                    >
                        <?php echo $textes['recette']['voir_recette']; ?>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require 'vues/pied_de_page.php'; ?>
