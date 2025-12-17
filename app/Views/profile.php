<!doctype html>
<?php $isLogged = isset($_SESSION['user']); ?>

<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Profil</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
  <div class="max-w-xl mx-auto bg-white p-6 rounded-2xl shadow">
    <h1 class="text-2xl font-bold mb-4">Mon profil</h1>

    <p class="text-gray-700">Nom : <b><?= htmlspecialchars($user['name']) ?></b></p>
    <p class="text-gray-700">Email : <b><?= htmlspecialchars($user['email']) ?></b></p>

    <a href="index.php?action=logout"
       class="inline-block mt-6 px-4 py-2 rounded-lg bg-orange-600 text-white hover:bg-orange-700">
      Se déconnecter
    </a>
  </div>
</body>
</html>
