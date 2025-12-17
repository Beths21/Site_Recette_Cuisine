<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($recette['titre']) ?> - Cook with Thaie</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Header -->
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <!-- Bloc central -->
    <main class="pt-24 md:pt-28 max-w-3xl mx-auto px-4 pb-10">
    <article class="bg-white rounded-xl shadow p-6 md:p-8">
            <!-- Image + titre -->
            <div class="flex flex-col md:flex-row gap-6 mb-6">
                <img 
                    src="<?= htmlspecialchars($recette['image']) ?>" 
                    alt="<?= htmlspecialchars($recette['titre']) ?>"
                    class="w-full md:w-64 h-48 object-cover rounded-lg"
                >
                <div>
                    <h2 class="text-2xl font-bold mb-2">
                        <?= htmlspecialchars($recette['titre']) ?>
                    </h2>
                    <p class="text-gray-600">
                        <?= htmlspecialchars($recette['description']) ?>
                    </p>
                </div>
            </div>

            <!-- Ingrédients -->
            <section class="mb-6">
                <h3 class="text-xl font-semibold mb-2">Ingrédients</h3>
                <ul class="list-disc list-inside space-y-1 text-gray-700">
                    <?php foreach (explode("\n", $recette['ingredients']) as $ingredient): ?>
                        <!-- ignore les lignes vides  -->
                         <?php if (trim($ingredient) !== ''): ?>     
                            <li><?= htmlspecialchars($ingredient) ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </section>

            <!-- Préparation -->
            <section>
                <h3 class="text-xl font-semibold mb-2">Préparation</h3>
                <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                    <?= htmlspecialchars($recette['preparation']) ?>
                </p>
            </section>

            <!-- Bouton retour -->
            <div class="mt-6">
                <a 
                    href="index.php" 
                    class="inline-flex items-center text-sm px-4 py-2 rounded-full border border-gray-400 text-gray-700 hover:bg-gray-800 hover:text-white transition"
                >
                    ← Retour aux recettes
                </a>
            </div>
        </article>
    </main>
    <footer class="bg-orange-900 text-orange-100 mt-12 pt-5 pb-3">
    <div class="max-w-5xl mx-auto px-4 grid grid-cols-1 sm:grid-cols-3 gap-6">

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
            © <?= date('Y') ?> Cuisine avec Thaie - Tous droits réservés.
        </p>
    </div>
    </footer>
    <script>
        
        (function () {
            //selection des elements
        const btn = document.querySelector('[data-menu-button]');
        const menu = document.querySelector('[data-menu]');
        if (!btn || !menu) return;

        function closeMenu() { menu.classList.add('hidden'); }
        

        // click interieur et exterieur 
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            menu.classList.toggle('hidden');
        });

        document.addEventListener('click', closeMenu);
        menu.addEventListener('click', (e) => e.stopPropagation());

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMenu();
        });
        })();
    </script>

    <!-- <?php include __DIR__ . '/partials/header_js.php'; ?> -->
</body>
</html>
