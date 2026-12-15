<?php

namespace App\Models;

class CategorieModel
{
    protected Engine $app;
    public function _construct($app)
    {
        $this->app = $app;
    }

    public function liste_categories():array
    {
        $statement = Flight::db()->prepare("select * from categorie");
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
