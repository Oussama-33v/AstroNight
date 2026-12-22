<?php
function validerSeance(array $data): array
{
    $errors = [];

    if ($data['titre'] === '' || strlen($data['titre']) > 150) {
        $errors[] = 'Le titre est obligatoire (150 caractères maximum).';
    }
    if ($data['date_seance'] === '' || strtotime($data['date_seance']) <= time()) {
        $errors[] = 'La date doit être dans le futur.';
    }
    if (!ctype_digit($data['capacite']) || (int) $data['capacite'] <= 0) {
        $errors[] = 'La capacité doit être un nombre entier positif.';
    }
    if (!is_numeric($data['prix']) || (float) $data['prix'] < 0) {
        $errors[] = 'Le prix doit être un nombre positif ou nul.';
    }
    if (!in_array($data['niveau'], ['debutant', 'intermediaire', 'avance'], true)) {
        $errors[] = 'Le niveau choisi est invalide.';
    }
    if (!ctype_digit($data['age_minimum'])) {
        $errors[] = 'L\'âge minimum doit être un nombre entier.';
    }

    return $errors;
}
