<?php
require_once __DIR__ . '/../../Models/User.php';

$isLogged = isset($_SESSION['user']);
$favIds = $isLogged ? User::getFavorites((int)$_SESSION['user']['id']) : [];

// On considère que si la variable n’existe pas, on est sur la page d’accueil
$estCategorie = isset($modeCategorie) && $modeCategorie === true;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cuisine avec Thaie</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>


<body class="bg-gray-100 min-h-screen">
  <!--  HEADER -->
  <?php include __DIR__ . '/../partials/header.php'; ?>

  <main class="pt-24">
    <?php if (!$estCategorie): ?>
      <!-- HERO -->
      <section class="relative min-h-[90vh] flex items-center" style="background-image: url('img/hero-bg.jpg');">
        <div class="absolute inset-0 bg-orange-900/40"></div>

        <div class="relative max-w-5xl mx-auto px-4 py-10 text-white">
          <div class="flex flex-col md:flex-row items-center gap-10">
            <div class="flex-1">
              <h2 class="text-4xl md:text-5xl font-extrabold mb-6 drop-shadow">
                Cuisiner simplement,<br> avec des recettes faciles
              </h2>
              <p class="text-lg text-orange-100 mb-4 max-w-xl">
                Cuisine avec Thaie vous propose des recettes rapides, savoureuses
                et accessibles à tous les niveaux.
              </p>
              <p class="text-orange-100 mb-6 max-w-xl">
                Explorez les recettes par moment de la journée, par régime, par fête
                ou par thématique, et trouvez l'inspiration en quelques clics.
              </p>

              <div class="flex flex-wrap gap-3">
                <span class="px-4 py-2 rounded-full bg-orange-500/90 text-white text-xs uppercase tracking-wide shadow">
                  Idées du quotidien
                </span>
                <span class="px-4 py-2 rounded-full bg-orange-400/90 text-white text-xs uppercase tracking-wide shadow">
                  Recettes rapides
                </span>
                <span class="px-4 py-2 rounded-full bg-orange-300/90 text-orange-900 text-xs uppercase tracking-wide shadow">
                  Plats de fête
                </span>
              </div>
            </div>

            <div class="flex-1">
              <div class="bg-white/10 border border-orange-200/40 backdrop-blur-md p-5 rounded-3xl shadow-lg">
                <img src="img/nourriture.jpg" alt="Assiette gourmande"
                     class="w-full rounded-2xl shadow-lg object-cover max-h-80">
              </div>
            </div>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <!-- PETIT MENU -->
    <section class="bg-white border-t border-orange-100">
      <div class="max-w-5xl mx-auto px-4 py-4">
        <ul class="flex flex-wrap gap-2">
          <li><a href="index.php?action=categorie&type=petit-dejeuner" class="px-4 py-2 bg-orange-400 text-white rounded-full text-sm hover:bg-orange-500">Petit déjeuner</a></li>
          <li><a href="index.php?action=categorie&type=dejeuner" class="px-4 py-2 bg-orange-400 text-white rounded-full text-sm hover:bg-orange-500">Déjeuner</a></li>
          <li><a href="index.php?action=categorie&type=diner" class="px-4 py-2 bg-orange-400 text-white rounded-full text-sm hover:bg-orange-500">Dîner</a></li>
          <li><a href="index.php?action=categorie&type=dessert" class="px-4 py-2 bg-orange-400 text-white rounded-full text-sm hover:bg-orange-500">Dessert</a></li>
        </ul>
      </div>
    </section>

    <!-- LISTE DES RECETTES -->
    <section class="max-w-5xl mx-auto px-4 pb-10 mt-8">
      <h2 class="text-xl font-semibold mb-4">Toutes les recettes</h2>

      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($recettes as $recette): ?>
          <div class="relative bg-white rounded-xl shadow hover:shadow-lg transition-shadow overflow-hidden">

            
            <button type="button"
              data-fav-id="<?= (int)$recette['id'] ?>"
              class="absolute top-2 right-2 z-50 w-10 h-10 rounded-full bg-white border border-orange-200 shadow
                     flex items-center justify-center text-2xl text-orange-600 hover:scale-110 transition
                     pointer-events-auto"
              title="Ajouter aux favoris">

              <!-- //verification de l'id dans favid -->
              <?= in_array((int)$recette['id'], $favIds, true) ? '♥' : '♡' ?>
            </button>

            
            <a href="index.php?action=detail&id=<?= (int)$recette['id'] ?>"
               class="block relative z-0">
              <img src="<?= htmlspecialchars($recette['image']) ?>"
                   alt="<?= htmlspecialchars($recette['titre']) ?>"
                   class="w-full h-40 object-cover">
              <div class="p-4">
                <h3 class="text-lg font-semibold mb-1">
                  <?= htmlspecialchars($recette['titre']) ?>
                </h3>
                <p class="text-sm text-gray-600">
                  <?= htmlspecialchars($recette['description']) ?>
                </p>
              </div>
            </a>

          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <footer class="bg-orange-900 text-orange-100 mt-8 pt-4 pb-3">
    <div class="max-w-5xl mx-auto px-4 grid grid-cols-1 sm:grid-cols-3 gap-4">

        <!-- Bloc 1 - À propos -->
        <div>
            <h3 class="text-lg font-semibold mb-3">À propos</h3>
            <p class="text-sm leading-relaxed">
                Cuisine avec Thaie est un site dédié aux recettes simples, rapides et savoureuses.
                Découvrez nos idées de repas adaptées à tous les moments de la journée.
            </p>
        </div>

        <!-- Bloc 2 - Liens utiles -->
        <div>
            <h3 class="text-lg font-semibold mb-3">Liens utiles</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="#" class="hover:underline">Contact</a></li>
                <li><a href="#" class="hover:underline">À propos</a></li>
                <li><a href="#" class="hover:underline">Mentions légales</a></li>
                <li><a href="#" class="hover:underline">Politique de confidentialité</a></li>
            </ul>
        </div>

        <!-- Bloc 3 - Réseaux sociaux -->
        <div>
            <h3 class="text-lg font-semibold mb-3">Suivez-nous</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="#" class="hover:underline">Instagram</a></li>
                <li><a href="#" class="hover:underline">Facebook</a></li>
                <li><a href="#" class="hover:underline">Pinterest</a></li>
                <li><a href="#" class="hover:underline">YouTube</a></li>
            </ul>
        </div>

    </div>

    <!-- Ligne de séparation -->
    <div class="border-t border-orange-700 mt-10 pt-4">
        <p class="text-center text-xs text-orange-200">
            © <?= date('Y') ?> Cuisine avec Thaie – Tous droits réservés.
        </p>
    </div>
    </footer>


  
  <script>
    //Écoute tous les clics sur la page
  document.addEventListener('click', (e) => {
    const burgerBtn = document.querySelector('[data-menu-button]');
    const burgerMenu = document.querySelector('[data-menu]');
    const userBtn = document.querySelector('[data-user-button]');
    const userMenu = document.querySelector('[data-user-menu]');


    //verification de l'existence des elements
    // Burger
    if (burgerBtn && burgerMenu && burgerBtn.contains(e.target)) {
      burgerMenu.classList.toggle('hidden');
      return;
    }
    if (burgerMenu && burgerBtn && !burgerMenu.contains(e.target) && !burgerBtn.contains(e.target)) {
      burgerMenu.classList.add('hidden');
    }

    // User dropdown
    if (userBtn && userMenu && userBtn.contains(e.target)) {
      userMenu.classList.toggle('hidden');
      return;
    }
    if (userMenu && userBtn && !userMenu.contains(e.target) && !userBtn.contains(e.target)) {
      userMenu.classList.add('hidden');
    }
  });
  </script>

  
  <script>
  document.addEventListener('click', async (e) => {
    //recuperation de l'ID dans la recette
  const btn = e.target.closest('[data-fav-id]');
  if (!btn) return;

  e.preventDefault();
  e.stopPropagation(); // empêche d'ouvrir la recette 

  const id = btn.getAttribute('data-fav-id');

  const res = await fetch(`index.php?action=togglefavorite&id=${id}&ajax=1`);
  const data = await res.json();

  if (!data.ok) {
    // pas connecté -> aller vers login
    window.location.href = 'index.php?action=login';
    return;
  }

  // met à jour le cœur sans recharger la page
  btn.textContent = data.favorited ? '♥' : '♡';
});
</script>


</body>
</html>
