<?php

use App\Controllers\StagiaireController;
use App\Controllers\UserController;

$uri = currentUri();

switch ($uri) {
    case '/test': {
            // test
            break;
        }

    case '/': {
            if (! isset($_SESSION['user'])) {
                redirect('/login');
                break;
            }

            $stagiaire = new StagiaireController();
            $stagiaire->index();
            break;
        }

    case '/stagiaires/create': {
            if (! isset($_SESSION['user'])) {
                redirect('/login');
                break;
            }

            $stagiaire = new StagiaireController();
            $stagiaire->create();
            break;
        }

    case '/stagiaires/store': {
            if (! isset($_SESSION['user'])) {
                redirect('/login');
                break;
            }

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                redirect('/');
                break;
            }

            $stagiaire = new StagiaireController();
            $stagiaire->store();
            break;
        }

    case '/stagiaires/edit': {
            if (! isset($_SESSION['user'])) {
                redirect('/login');
                break;
            }

            $stagiaire = new StagiaireController();
            $stagiaire->edit();
            break;
        }

    case '/stagiaires/update': {
            if (! isset($_SESSION['user'])) {
                redirect('/login');
                break;
            }

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                redirect('/');
                break;
            }

            $stagiaire = new StagiaireController();
            $stagiaire->update();
            break;
        }

    case '/stagiaires/delete': {
            if (! isset($_SESSION['user'])) {
                redirect('/login');
                break;
            }

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                redirect('/');
                break;
            }

            $stagiaire = new StagiaireController();
            $stagiaire->destroy();
            break;
        }

    case '/login': {
            if (isset($_SESSION['user'])) {
                redirect('/');
                break;
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $user = new UserController();
                $user->store();
                break;
            }

            $user = new UserController();
            $user->create();
            break;
        }

    case '/logout': {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                redirect('/');
                break;
            }

            $user = new UserController();
            $user->destroy();
            break;
        }

    default: {
            view('404');
        }
}
