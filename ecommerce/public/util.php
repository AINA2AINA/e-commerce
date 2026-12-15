<?php

require __DIR__ . '/../app/models/categorie.php';

class Util
{
    public static function page($view, $data): void
    {
        $model = new CategorieModel(Flight::db());
        $categories = $model->liste_categories();

        Flight::render('partials/header', ['categories' => $categories], 'header');
        Flight::render('partials/footer', [], 'footer');
        Flight::render($view, $data, 'contenu');
        Flight::render('layout', ['titre' => 'Accueil']);
    }
}
