<?php

namespace App\Models;

class Stagiaire extends Model
{
    public function validate()
    {
        $errors = [];

        matchError('cne', $this->attributes['cne'], "/^\d+$/", $errors, 'CNE doit contenir uniquement des chiffres.');
        matchError('nom', $this->attributes['nom'], "/^[a-zA-Z\s]+$/", $errors, 'Nom doit contenir uniquement des lettres.');
        matchError('prenom', $this->attributes['prenom'], "/^[a-zA-Z\s]+$/", $errors, 'Prénom doit contenir uniquement des lettres.');
        matchError('date_naissance', $this->attributes['date_naissance'], "/^\d{4}-\d{2}-\d{2}$/", $errors, 'Date invalide (exemple: 2000-01-01).');
        [$year, $month, $day] = explode('-', $this->attributes['date_naissance']);
        if (! checkdate($month, $day, $year)) {
            $errors['date_naissance'] = 'Date invalide (exemple: 2000-01-01).';
        }
        if (! filter_var($this->attributes['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Donner une email valide.';
        }
        matchError('telephone', $this->attributes['telephone'], "/^0\d{9}$/", $errors, 'Téléphone doit commencer par 0 suivi de 9 chiffres.');
        matchError('filiere', $this->attributes['filiere'], "/^[A-Z]{2,}$/", $errors, 'Prénom doit contenir uniquement des lettres.');

        return $errors;
    }
}
