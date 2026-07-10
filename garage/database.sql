CREATE DATABASE vehicule;

\c véhicule;

CREATE TABLE reparations(
    id SERIAL PRIMARY KEY,
    plaque_immatriculation VARCHAR(50) NOT NULL,
    nom_client VARCHAR(100) NOT NULL,
    heures_travail INT NOT NULL,
    type_intervention VARCHAR(20) CHECK (
        type_intervention IN (
            'DIAGNOSTIC',
            'MECANIQUE',
            'CARROSSERIE'
        )
    ),
    statut VARCHAR(20) DEFAULT 'EN_ATTENTE' CHECK (
        statut IN (
            'EN_ATTENTE',
            'TERMINEE'
        )
    )
);

INSERT INTO reparations
(plaque_immatriculation, nom_client, heures_travail, type_intervention, statut)
VALUES
('DK-1234-AA', 'Assane Mbengue', 2, 'DIAGNOSTIC', 'EN_ATTENTE'),
('DK-5678-BB', 'Mamadou DIOP', 5, 'MECANIQUE', 'TERMINEE'),
('DK-9012-CC', 'Awa FALL', 3, 'CARROSSERIE', 'EN_ATTENTE'),
('DK-3456-DD', 'Cheikh BA', 4, 'MECANIQUE', 'TERMINEE'),
('DK-7890-EE', 'Fatou SARR', 1, 'DIAGNOSTIC', 'EN_ATTENTE'),
('DK-2468-FF', 'Ibrahima SECK', 6, 'CARROSSERIE', 'EN_ATTENTE');