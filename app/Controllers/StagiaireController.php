<?php

namespace App\Controllers;

use App\Models\Stagiaire;

class StagiaireController
{
    public function index()
    {
        $stagiares = Stagiaire::all();

        return view('stagiaires/index', [
            'stagiaires' => $stagiares,
            'username' => $username ?? 'guest',
        ]);
    }

    public function create()
    {
        return view('stagiaires/create');
    }

    public function store()
    {
        $stagiaire = new Stagiaire($_POST);

        $errors = $stagiaire->validate();

        // cne, email and telephone must be unique
        $errors['general'] = '';
        if ($stagiaire->isNotUnique('cne')) {
            $errors['general'] .= 'CNE doit être unique.<br>';
            $errors['cne'] = '';
        }
        if ($stagiaire->isNotUnique('email')) {
            $errors['general'] .= 'Email doit être unique.<br>';
            $errors['email'] = '';
        }
        if ($stagiaire->isNotUnique('telephone')) {
            $errors['general'] .= 'Téléphone doit être unique.<br>';
            $errors['telephone'] = '';
        }

        // turn back with errors and old values
        if (count($errors) > 1) {
            flash('errors', $errors);
            flash('old', $_POST);
            redirect('/stagiaires/create');
        }

        $stagiaire->save();

        flash('success', 'Stagiaire a été ajouté avec succès.');
        redirect('/stagiaires/create');
    }

    public function edit()
    {
        $id = $_GET['id'];

        if (! isset($id)) {
            redirect('/');
        }

        $stagiaire = Stagiaire::find($id);
        return view('stagiaires/edit', ['stagiaire' => $stagiaire]);
    }

    public function update()
    {
        $stagiaire = new Stagiaire($_POST);
        $errors = $stagiaire->validate();

        // cne, email and telephone must be unique
        $errors['general'] = '';
        if ($stagiaire->isNotUnique('cne', true)) {
            $errors['general'] .= 'CNE doit être unique.<br>';
            $errors['cne'] = '';
        }
        if ($stagiaire->isNotUnique('email', true)) {
            $errors['general'] .= 'Email doit être unique.<br>';
            $errors['email'] = '';
        }
        if ($stagiaire->isNotUnique('telephone', true)) {
            $errors['general'] .= 'Téléphone doit être unique.<br>';
            $errors['telephone'] = '';
        }

        if (count($errors) > 1) {
            flash('errors', $errors);
            flash('old', [
                'stagiaire' => $_POST
            ]);
            redirect("/stagiaires/edit?id={$stagiaire->id}");
        }

        Stagiaire::update($stagiaire);

        flash('success', 'Informations du stagiaire ont été modifiées avec succès.');
        redirect('/');
    }

    public function destroy()
    {
        $id = $_POST['id'];

        if (! isset($id)) {
            redirect('/');
        }

        Stagiaire::delete($_POST['id']);

        flash('success', 'Stagiaire a été supprimé avec succès.');
        redirect('/');
    }
}
