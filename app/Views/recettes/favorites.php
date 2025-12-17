<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Mes recettes préférées</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <?php include __DIR__ . '/../partials/header.php'; ?>

  <main class="pt-24 max-w-5xl mx-auto px-4 pb-10">
    <h1 class="text-2xl font-bold text-orange-700 mb-6">Mes recettes préférées</h1>

    <?php if (empty($recettes)): ?>
      <div class="bg-white rounded-xl p-6 shadow border border-orange-100">
        <p class="text-gray-700">Vous n’avez encore ajouté aucune recette en favoris.</p>
        <a href="index.php" class="inline-block mt-4 text-orange-700 hover:underline">← Retour à l’accueil</a>
      </div>
    <?php else: ?>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($recettes as $recette): ?>
          <?php $isFav = in_array((int)$recette['id'], $favIds, true); ?>

          <div id="recette-<?= (int)$recette['id'] ?>" class="relative bg-white rounded-xl shadow overflow-hidden">
            <button
                type="button"
                data-fav-id="<?= (int)$recette['id'] ?>"
                class="absolute top-3 right-3 z-10 px-3 py-1 rounded-full text-sm border bg-orange-600 text-white border-orange-600"
                title="Retirer des favoris"
                >
                ♥
            </button>

            <a href="index.php?action=detail&id=<?= (int)$recette['id'] ?>" class="block">
              <img src="<?= htmlspecialchars($recette['image']) ?>" class="w-full h-40 object-cover" alt="">
              <div class="p-4">
                <h3 class="text-lg font-semibold mb-1"><?= htmlspecialchars($recette['titre']) ?></h3>
                <p class="text-sm text-gray-600"><?= htmlspecialchars($recette['description']) ?></p>
              </div>
            </a>
          </div>

        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
  



  <script>
document.addEventListener('click', async (e) => {
  const btn = e.target.closest('[data-fav-id]');
  if (!btn) return;

  e.preventDefault();
  e.stopPropagation();

  const id = btn.getAttribute('data-fav-id');

  const res = await fetch(`index.php?action=togglefavorite&id=${id}&ajax=1`);
  const data = await res.json();

  if (!data.ok) {
    window.location.href = 'index.php?action=login';
    return;
  }

  // ✅ si on retire un favori depuis la page favoris, on peut retirer la carte
  if (!data.favorited) {
    btn.closest('.relative')?.remove();
  } else {
    btn.textContent = '♥';
  }
});
</script>


<?php include __DIR__ . '/../partials/header_js.php'; ?>
</body>
</html>
