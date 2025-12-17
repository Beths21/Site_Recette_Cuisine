<?php

 namespace App\Models;

  class Recette
  {
    public static function toutelesrecettes(){
        // Try to load recipes from configured JSON file
        // if (defined('RECIPES_DATA_PATH') && file_exists(RECIPES_DATA_PATH)) {
        //     $content = file_get_contents(RECIPES_DATA_PATH);
        //     $data = json_decode($content, true);
        //     return is_array($data) ? $data : [];
        // }

        // Fallback to bundled array
        return[
            [
                'id' => 1,
                'titre' => 'Tarte aux pommes',
                'image' => 'img/tarteaupomme.jpg',
                'description' => 'Une délicieuse tarte aux pommes caramélisées.',
                'ingredients' => "300 g de semoule\n3 carottes\n2 courgettes\n1 oignon\n200 g de pois chiches\nÉpices (ras el hanout, sel, poivre)",
                'preparation' => "1. Préchauffer le four à 180°C.\n2. Étaler la pâte.\n3. Disposer les pommes.\n4. Enfourner 30 minutes.",
                'categorie' => 'dessert'
            ],
            
            
            [
                'id' => 11,
                'titre' => 'Parmentier de canard aux légumes d’automne',
                'image' => 'img/parmentier.jpg',
                'description' => 'Un parmentier de canard aux légumes d’automne.',
                'ingredients' => "1 canard\n2 pommes de terre\n2 carottes\n1 oignon\n200 g de fromage râpé",
                'preparation' => "1. Préparer les légumes.\n2. Cuire le canard.\n3. Assembler et servir chaud.",
                'categorie' => 'diner'
            ],
            
            [
                'id' => 12,
                'titre' => 'Sauté de dinde à la moutarde et aux châtaignes',
                'image' => 'img/sauté_de_dinde.jpg',
                'description' => 'Un parmentier de canard aux légumes d’automne.',
                'ingredients' => "1 canard\n2 pommes de terre\n2 carottes\n1 oignon\n200 g de fromage râpé",
                'preparation' => "1. Préparer les légumes.\n2. Cuire le canard.\n3. Assembler et servir chaud.",
                'categorie' => 'diner'
            ],
            [
                'id' => 13,
                'titre' => 'Spaghetti à la sauce béchamel',
                'image' => 'img/spagetti.jpg',
                'description' => 'Un spaghetti à la sauce béchamel.',
                'ingredients' => "300 g de spaghetti\n100 g de beurre\n100 g de farine\n500 ml de lait\nSel, poivre",
                'preparation' => "1. Faire fondre le beurre.\n2. Ajouter la farine et mélanger.\n3. Verser le lait petit à petit.\n4. Laisser épaissir et servir chaud.",
                'categorie' => 'dejeuner'
            ],
            [
                'id' => 14,
                'titre' => 'Salade niçoise',
                'image' => 'img/salade niçoise.jpg',
                'description' => 'Un plat traditionnel français avec salade, pois chiches et poisson.',
                'ingredients' => "100 g de pois chiches\n2 carottes\n1 oignon\n2 tomates\n50 g de fromage râpé",
                'preparation' => "1. Préparer les légumes.\n2. Cuire les pois chiches.\n3. Assembler et servir frais.",
                'categorie' => 'dejeuner'
            ],
            [
                'id' => 15,
                'titre' => 'Puree de pomme de terre',
                'image' => 'img/pureepommedeterre.jpg',
                'description' => 'Une délicieuse tarte aux pommes caramélisées.',
                'ingredients' => "300 g de semoule\n3 carottes\n2 courgettes\n1 oignon\n200 g de pois chiches\nÉpices (ras el hanout, sel, poivre)",
                'preparation' => "1. Préchauffer le four à 180°C.\n2. Étaler la pâte.\n3. Disposer les pommes.\n4. Enfourner 30 minutes.",
                'categorie' => 'dejeuner'
            ],
            [
                'id' => 16,
                'titre' => 'Cotelette de porc',
                'image' => 'img/cotelette de porc roti.jpg',
                'description' => 'Une délicieuse cotelette de porc.',
                'ingredients' => "4 cotelettes de porc\n2 pommes de terre\n1 oignon\n200 g de fromage râpé",
                'preparation' => "1. Préparer les légumes.\n2. Cuire les cotelettes.\n3. Assembler et servir chaud.",
                'categorie' => 'diner'
            ],
            [
                'id' => 17,
                'titre' => 'Coucous au poulet',
                'image' => 'img/couscous.jpg',
                'description' => 'Un délicieux coucous au poulet.',
                'ingredients' => "200 g de coucous\n1 poulet\n2 carottes\n1 oignon\n200 g de fromage râpé",
                'preparation' => "1. Préparer les légumes.\n2. Cuire le poulet.\n3. Assembler et servir chaud.",
                'categorie' => 'diner'
            ],
            [
                'id' => 18,
                'titre' => 'Lasagne au jambon',
                'image' => 'img/lasagne au jambon.jpg',
                'description' => 'Une délicieuse lasagne au jambon.',
                'ingredients' => "200 g de lasagnes\n150 g de jambon\n2 carottes\n1 oignon\n200 g de fromage râpé",
                'preparation' => "1. Préparer les légumes.\n2. Cuire les lasagnes.\n3. Assembler et servir chaud.",
                'categorie' => 'diner'
            ],
            [
                'id' => 19,
                'titre' => 'Poulet roti',
                'image' => 'img/pouletroti.jpg',
                'description' => 'Un délicieux poulet roti.',
                'ingredients' => "1 poulet\n2 carottes\n1 oignon\n200 g de fromage râpé",
                'preparation' => "1. Préparer les légumes.\n2. Cuire le poulet.\n3. Assembler et servir chaud.",
                'categorie' => 'diner'
            ],
            [
                'id' => 20,
                'titre' => 'Omelette nature',
                'image' => 'img/omelette.png',
                'description' => 'Une délicieuse omelette nature.',
                'ingredients' => "4 œufs\n100 g de fromage râpé",
                'preparation' => "1. Battre les œufs.\n2. Cuire l'omelette.\n3. Servir chaud.",
                'categorie' => 'dejeuner'
            ],
            [
                'id' => 21,
                'titre' => 'Salade César',
                'image' => 'img/salade cesar.jpg',
                'description' => 'Une délicieuse salade César.',
                'ingredients' => "100 g de poulet\n2 carottes\n1 oignon\n2 tomates\n50 g de fromage râpé",
                'preparation' => "1. Préparer les légumes.\n2. Cuire le poulet.\n3. Assembler et servir frais.",
                'categorie' => 'dejeuner'
            ],
            
            [
                'id' => 23,
                'titre' => 'Dessert au chocolat',
                'image' => 'img/dessert au chocolat.jpg',
                'description' => 'Un délicieux dessert au chocolat.',
                'ingredients' => "100 g de chocolat\n50 g de beurre\n50 g de sucre\n2 œufs",
                'preparation' => "1. Faire fondre le chocolat.\n2. Mélanger les ingrédients.\n3. Cuire le dessert.",
                'categorie' => 'dessert'
            ],
            [
                'id' => 24,
                'titre' => 'Pain de patate douce',
                'image' => 'img/pain de patate douce.jpg',
                'description' => 'Un délicieux pain de patate douce.',
                'ingredients' => "200 g de patate douce\n100 g de farine\n50 g de beurre\n50 g de sucre",
                'preparation' => "1. Préparer les ingrédients.\n2. Cuire le pain.\n3. Servir chaud.",
                'categorie' => 'dessert'
            ],
        ];

    }
    
    
    public static function trouverRecette($id){
        foreach(self::toutelesrecettes() as $recette){
            if ($recette['id'] == $id){
                return $recette;
            }
        }
        return null ;

         }


    
    public static function parCategorie($type){
        $type = strtolower($type);
        $resultat = []; 

       foreach (self::toutelesrecettes() as $recette) {
            if (isset($recette['categorie']) && strtolower($recette['categorie']) === $type) {
                $resultat[] = $recette;
            }
        }

        return $resultat;
         }
 }

// Backwards compatibility for non-namespaced code
if (!class_exists('Recette', false)) {
    class_alias(__NAMESPACE__ . '\\Recette', 'Recette');
}
?>