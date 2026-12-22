CREATE TABLE IF NOT EXISTS seances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    description TEXT,
    date_seance DATETIME NOT NULL,
    capacite INT NOT NULL,
    prix DECIMAL(8,2) NOT NULL DEFAULT 0,
    niveau VARCHAR(30) NOT NULL DEFAULT 'debutant',
    age_minimum INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


INSERT INTO seances (titre, description, date_seance, capacite, prix, niveau, age_minimum) VALUES
('Découverte de la Lune', 'Observation des cratères au télescope.', '2027-01-10 20:00:00', 20, 50.00, 'debutant', 6),
('Initiation à l''astrophotographie', 'Photographier les planètes avec un reflex.', '2027-01-17 21:00:00', 10, 120.00, 'intermediaire', 12),
('Soirée enfants : les constellations', 'Atelier ludique et observation à l''œil nu.', '2027-01-24 19:00:00', 25, 30.00, 'debutant', 5);
