<?php
namespace App\Controllers;

use App\Models\User;
use App\Models\Recette;

// Ensure BaseController exists when Composer autoload is not present
if (!class_exists(BaseController::class) && file_exists(__DIR__ . '/BaseController.php')) {
    require_once __DIR__ . '/BaseController.php';
}


// Ensure model classes exist when Composer autoload is not present
if (!class_exists(User::class) && file_exists(__DIR__ . '/../Models/User.php')) {
    require_once __DIR__ . '/../Models/User.php';
}
if (!class_exists(Recette::class) && file_exists(__DIR__ . '/../Models/Recette.php')) {
    require_once __DIR__ . '/../Models/Recette.php';
}

class RecetteController extends BaseController
{
    // Affiche la liste des recettes
    public function index()
    {
        $recettes = Recette::toutelesrecettes();
        $modeCategorie = false;
        include __DIR__ . '/../Views/recettes/index.php';
    }
     

    // Affiche les détails d'une recette
    public function detail($id)
    {
        // Trouve la recette par son ID
        $recette = Recette::trouverRecette($id);
        if (!$recette) {
            echo "Recette introuvable";
            return;
        }
        include __DIR__ . '/../Views/recettes/details.php';
    }

    // Affiche les recettes d'une catégorie
    public function categorie($type)
    {
        $recettes = Recette::parCategorie($type);
        $modeCategorie = true;
        $categorieSelectionnee = $type;
        
        include __DIR__ . '/../Views/recettes/index.php';
    }
    

    
    public function login()
    {
        // Vérifie si l'utilisateur est déjà connecté
        if (isset($_SESSION['user'])) {
            $this->redirect('index.php');

        }

        $error = null;
        
        
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = User::verifyLogin($email, $password);

            if ($user) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                ];
                $this->redirect('index.php');

            } else {
                $error = "Identifiants incorrects.";
            }
        }

        include __DIR__ . '/../Views/login.php';
    }

    // Affiche le formulaire d'inscription
    public function register()
    {
        if (isset($_SESSION['user'])) {
            $this->redirect('index.php');

        }
        

        //
        $error = null;
        

        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $password2 = $_POST['password2'] ?? '';
            

            // Vérifie si tous les champs sont remplis
            if (trim($name) === '' || trim($email) === '' || $password === '' || $password2 === '') {
                $error = "Tous les champs sont obligatoires.";
            } elseif ($password !== $password2) {
                $error = "Les mots de passe ne correspondent pas.";
            } else {
                try {
                    $user = User::create($name, $email, $password);
                    $_SESSION['user'] = [
                        'id' => $user['id'],
                        'name' => $user['name'],
                        'email' => $user['email'],
                    ];
                    $this->redirect('index.php');

                } catch (Exception $e) {
                    $error = $e->getMessage();
                }   
            }
        }

            include __DIR__ . '/../Views/register.php';
        }

        public function profile()
        {
            $this->requireAuth();
            $user = $_SESSION['user'];
            include __DIR__ . '/../Views/profile.php';
        }

        public function logout()
        {
            $_SESSION = [];
            if (session_id() !== '' || isset($_COOKIE[session_name()])) {
                setcookie(session_name(), '', time() - 3600, '/');
            }
            session_destroy();
            $this->redirect('index.php?action=login');

        }


        // Gère l'ajout ou la suppression d'une recette en favoris
        public function toggleFavorite()
        {
            
            $isAjax = isset($_GET['ajax']);

            // si pas connecté
            if (!isset($_SESSION['user'])) {
                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode(['ok' => false]);
                    exit;
                }
                $this->redirect('index.php?action=login');
            }

            $recetteId = (int)($_GET['id'] ?? 0);
            $userId = (int)$_SESSION['user']['id'];

            $favIds = User::getFavorites($userId);

            if (in_array($recetteId, $favIds, true)) {
                User::removeFavorite($userId, $recetteId);
                $favorited = false;
            } else {
                User::addFavorite($userId, $recetteId);
                $favorited = true;
            }

            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['ok' => true, 'favorited' => $favorited]);
                exit;
            }

            $this->redirect('index.php');
        }




        public function favorites()
        {
            $this->requireAuth();

            $userId = (int)$_SESSION['user']['id'];
            $favIds = User::getFavorites($userId);

            $toutes = Recette::toutelesrecettes();

            // garder seulement les recettes dont l'id est dans favIds
            $recettes = array_values(array_filter($toutes, function ($r) use ($favIds) {
                return in_array((int)$r['id'], $favIds, true);
            }));

            include __DIR__ . '/../Views/recettes/favorites.php';
        }



}
