<?php

namespace App\Controllers;

use App\Models\User;
use Core\Database;

class UserController
{
    public function create()
    {
        return view('/auth/login');
    }

    public function store()
    {
        $username = $_POST['username'];
        $password = $_POST['password'];

        flash('old', ['username' => $username]);

        // validation
        if (empty($username) || empty($password)) {
            flash('errors', ['general' => 'Aucun compte correspondant trouvé pour cette username et ce mot de passe.']);
            redirect('/login');
        }

        // attempt to login
        $user = new User([
            'username' => $username,
            'password' => $password,
        ]);
        $isLogin = $user->attempt();

        if (! $isLogin) {
            flash('errors', ['general' => 'Aucun compte correspondant trouvé pour cette username et ce mot de passe.']);
            redirect('/login');
        }

        redirect('/');
    }

    public function destroy()
    {
        User::logout();

        redirect('/login');
    }
}
