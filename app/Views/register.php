<!DOCTYPE html>
<?php $isLogged = isset($_SESSION['user']); ?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Cuisine avec Thaie</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50 min-h-screen flex flex-col">

    <!-- HEADER -->
    <?php include __DIR__ . '/partials/header.php'; ?>

    <!-- CONTENU PAGE -->
    <main class="flex items-center justify-center flex-1 pt-28 px-4">

        <div class="bg-white rounded-2xl shadow-xl p-8 w-full max-w-md border border-orange-200">
            
            <h2 class="text-2xl font-bold text-center text-orange-700 mb-6">Inscription</h2>

            <?php if (!empty($error)): ?>
        <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 border border-red-200">
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="index.php?action=register">
            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Nom complet</label>
                <input
                    type="text"
                    name="name"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-orange-500"
                    placeholder="Votre nom et prénom"
                >
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Email</label>
                <input
                    type="email"
                    name="email"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-orange-500"
                    placeholder="exemple@mail.com"
                >
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Mot de passe</label>
                <input
                    type="password"
                    name="password"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-orange-500"
                    placeholder="Choisissez un mot de passe"
                >
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 mb-1">Confirmer le mot de passe</label>
                <input
                    type="password"
                    name="password2"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-orange-500"
                    placeholder="Répétez le mot de passe"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-orange-600 text-white py-2 rounded-lg hover:bg-orange-700 transition font-semibold"
            >
                Créer mon compte
            </button>
        </form>

            <!-- Lien vers connexion -->
            <div class="text-center mt-4">
                <p class="text-sm text-gray-600">Vous avez déjà un compte ?</p>
                <a 
                    href="index.php?action=login"
                    class="inline-block mt-2 px-4 py-2 text-orange-700 border border-orange-500 rounded-lg hover:bg-orange-500 hover:text-white transition font-medium"
                >
                    Se connecter
                </a>
            </div>

        </div>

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


    

    
</body>
</html>