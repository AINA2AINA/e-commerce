CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');



CREATE TABLE produit (
    id              INT PRIMARY KEY AUTO_INCREMENT ,
    nom             VARCHAR(100),
    prix            INT ,
    description     VARCHAR(100),
    note            INT ,
    photo           VARCHAR(100),
    categorie_id    INT 

    CONSTRAINT fk_t_categorie_id FOREIGN KEY (categorie_id) REFERENCES categorie(id);

);

INSERT INTO produit(nom,prix,description,note,photo,categorie_id) VALUES("Robe", 2000, "classic dress", 3, "  ", 1 );
INSERT INTO produit(nom,prix,description,note,photo,categorie_id) VALUES("Chemise", 4000, "New green jacket ", 4, "  ", 1 );
INSERT INTO produit(nom,prix,description,note,photo,categorie_id) VALUES("chapeau", 2000, "Spring collection", 2, "  ", 1 );

INSERT INTO produit(nom,prix,description,note,photo,categorie_id) VALUES("pantalon", 6000, "classic Spring", 3, "  ", 2 );
INSERT INTO produit(nom,prix,description,note,photo,categorie_id) VALUES("tennis", 5000, "Air force ", 5, "  ", 2 );
INSERT INTO produit(nom,prix,description,note,photo,categorie_id) VALUES("montre", 3000, "LOve Nana ", 4, "  ", 2 );

INSERT INTO produit(nom,prix,description,note,photo,categorie_id) VALUES("casquette", 3000, "Summer Cap ", 4, "  ", 3 );
INSERT INTO produit(nom,prix,description,note,photo,categorie_id) VALUES("cartable", 3000, "School collection ", 3, "  ", 3 );
INSERT INTO produit(nom,prix,description,note,photo,categorie_id) VALUES("lunette", 3000, "classic Kid", 5, "  ", 3 );

