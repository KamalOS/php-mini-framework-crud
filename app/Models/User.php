<?php

namespace App\Models;

use Core\Database;
use DateTime;

class User extends Model
{
    public function attempt()
    {
        $db = Database::db();
        $statement = $db->prepare('SELECT * FROM users WHERE username = :username');
        $statement->execute([
            ':username' => $this->username,
        ]);
        $user = $statement->fetch();

        if ($user && ($user['password'] === $this->password)) {
            $this->login($user['id']);
            return true;
        }

        return false;
    }

    public function login($id)
    {
        $now = (new DateTime('now'))->format('Y-m-d H:i:s');
        $last_visit = isset($_COOKIE['last_visit']) ? ('Dernière visite: ' . $_COOKIE['last_visit']) : 'Première visite';
        setcookie('last_visit', $now, time() + 60 * 60 * 24 * 30, '/');

        $_SESSION['user'] = [
            'id' => $id,
            'username' => $this->username,
            'last_visit' => $last_visit,
        ];

        session_regenerate_id(true);
    }

    static public function logout()
    {
        // clear session superglobal
        $_SESSION = [];

        // delete session file in temp
        session_destroy();

        // delete cookie (in browser)
        $params = session_get_cookie_params();
        setcookie('PHPSESSID', '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
}
