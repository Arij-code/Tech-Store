CREATE TABLE categories (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE produits (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    stock INTEGER DEFAULT 0,
    categorie_id INTEGER REFERENCES categories(id)
);

CREATE TABLE commandes (
    id SERIAL PRIMARY KEY,
    date_commande TIMESTAMP DEFAULT NOW(),
    total DECIMAL(10,2) NOT NULL,
    statut VARCHAR(50) DEFAULT 'validée'
);

CREATE TABLE commande_lignes (
    id SERIAL PRIMARY KEY,
    commande_id INTEGER REFERENCES commandes(id),
    produit_id INTEGER REFERENCES produits(id),
    quantite INTEGER NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL
);

INSERT INTO categories (nom) VALUES 
('Smartphones & Tablettes'), 
('Informatique'), 
('Audio & Gaming');

INSERT INTO produits (nom, description, prix, stock, categorie_id) VALUES
('Samsung Galaxy S24', 'Ecran 6.7 pouces, 256Go, 5G',4000.00 .00, 8, 1),
('iPhone 15 Pro', 'Puce A17, Titanium, 128Go', 3999.00, 10, 1),
('iPad Air M2', 'Ecran 11 pouces, Wi-Fi, 256Go', 2599.00,7, 1),
('Laptop HP Pavilion', 'Intel i5, 16Go RAM, 512Go SSD', 3299.00, 16, 2),
('Souris Logitech MX', 'Sans fil, ergonomique', 299.00, 35, 2),
('Samsung Galaxy Watch 6', 'GPS, sante, 44mm', 899.00, 13, 3),
('AirPods Pro 2', 'Reduction de bruit active', 1199.00, 25, 3),
('PS5 Controller', 'DualSense, blanc', 399.00, 18, 3);