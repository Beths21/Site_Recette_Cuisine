<?php
// header commun (utilise la session)
$isLogged = isset($_SESSION['user']);
?>

<header class="fixed top-0 left-0 right-0 bg-white shadow z-20">
  <div class="w-full flex items-center justify-between gap-4 px-4 py-3">
    
    <!-- Logo / titre : retour accueil -->
    <a href="index.php" class="flex items-center gap-4">
      <img src="img/logo.jpg" alt="logo" class="w-14 h-14 rounded-full object-cover">
      <div>
        <h1 class="text-xl font-bold">Recette facile</h1>
        <p class="text-sm text-gray-500">Cook with Thaie</p>
      </div>
    </a>

    <!-- Partie droite -->
    <div class="flex items-center gap-3 ml-auto pr-1 sm:pr-4">

    
      <?php if (!$isLogged): ?>
        <a
          href="index.php?action=login"
          class="hidden sm:inline-flex items-center px-4 py-2 rounded-full bg-orange-500 text-white text-sm font-medium hover:bg-orange-600 transition"
        >
          Se connecter
        </a>
      <?php else: ?>
        <!-- Nom + dropdown Déconnexion -->
        <div class="relative">
          <button
            type="button"
            data-user-button
            class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-orange-50 text-orange-800 border border-orange-100 hover:bg-orange-100 transition text-sm font-medium"
          >
          
            <?= htmlspecialchars($_SESSION['user']['name']) ?>
            <span class="text-xs">▾</span>
          </button>

          <div
            data-user-menu
            class="hidden absolute right-0 mt-2 w-44 bg-white border border-gray-200 rounded-xl shadow-lg text-sm z-30"
          >
            <a href="index.php?action=logout" class="block px-4 py-2 hover:bg-gray-50 rounded-xl">
              Déconnexion
            </a>
          </div>
        </div>
      <?php endif; ?>

      <!-- Menu 3 barres  -->
      <div class="relative">
        <button
          type="button"
          data-menu-button
          class="flex flex-col justify-center items-center w-10 h-10 border border-gray-300 rounded-full hover:bg-gray-100 transition"
        >
          <span class="block w-5 h-0.5 bg-orange-500 mb-1"></span>
          <span class="block w-5 h-0.5 bg-orange-500 mb-1"></span>
          <span class="block w-5 h-0.5 bg-orange-500"></span>
        </button>

    

            <!-- Contenu du menu -->
            <div 
                id="menu-header" data-menu
                class="hidden absolute right-0 mt-2 w-64 bg-white border border-gray-200 rounded-xl shadow-lg text-sm z-10"
            >
                <div class="px-4 py-2 border-b font-semibold text-gray-700">
                    Menu
                </div>
                <a href="#" class="block px-4 py-2 hover:bg-gray-50">Recettes par catégorie</a>
                <a href="#" class="block px-4 py-2 hover:bg-gray-50">Recettes par régime</a>
                <a href="#" class="block px-4 py-2 hover:bg-gray-50">Recettes par fêtes</a>
                <!-- Sous-menu thématique -->
                <div class="relative group">
                    <button 
                        type="button" data-menu-button
                        class="w-full flex items-center justify-between px-4 py-2 hover:bg-gray-50"
                    >
            <!-- Sous-menu thématique -->
            <div class="relative group">
                <button 
                    type="button"
                    class="w-full flex items-center justify-between px-4 py-2 hover:bg-gray-50"
                >
                    <span>Recettes par thématique</span>
                    <span class="text-xs text-gray-500">▾</span>
                </button>

                <!-- Sous-menu qui apparaît au survol -->
                <div class="hidden group-hover:block bg-white border-t border-gray-100">
                    <a href="index.php?action=categorie&type=rapides" 
                    class="block px-5 py-2 text-gray-700 hover:bg-gray-50">
                        Recettes rapides
                    </a>
                    <a href="index.php?action=categorie&type=legere" 
                    class="block px-5 py-2 text-gray-700 hover:bg-gray-50">
                        Recettes légères
                    </a>
                    <a href="index.php?action=categorie&type=monde" 
                    class="block px-5 py-2 text-gray-700 hover:bg-gray-50">
                        Cuisine du monde
                    </a>
                    <a href="index.php?action=categorie&type=famille" 
                    class="block px-5 py-2 text-gray-700 hover:bg-gray-50 rounded-b-xl">
                        Plats familiaux
                    </a>
                </div>
            </div>
            <a href="index.php?action=favorites" class="block px-4 py-2 hover:bg-gray-50">Mes favoris</a>
            <a href="#" class="block px-4 py-2 hover:bg-gray-50">Conseils et astuces</a>
            <a href="#" class="block px-4 py-2 hover:bg-gray-50">FAQ</a>
            <a href="#" class="block px-4 py-2 hover:bg-gray-50 rounded-b-xl">Contact</a>
            <a href="#" class="block px-4 py-2 hover:bg-gray-50 rounded-b-xl">Acceuil</a>
        </div>
      </div>

    </div>
  </div>
</header>
