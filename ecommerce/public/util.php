<?php

class Util
{
    public static function page($view, $data): void
    {
        Flight::render('partials/header', ['categories' => null], 'header');
        Flight::render('partials/footer', [], 'footer');
        Flight::render($view, $data, 'contenu');
        Flight::render('layout', ['titre' => 'Accueil']);
    }
}
