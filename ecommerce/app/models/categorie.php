<?php

namespace App\Models;

class categorie
{
    public function liste_categories():array
    {
        $statement = Flight::db()->prepare("select * from categorie");
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
