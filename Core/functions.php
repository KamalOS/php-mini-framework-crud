<?php

function dd(...$values)
{
    foreach ($values as $value) {
        echo '<pre>';
        var_dump($value);
        echo '</pre>';
    }

    die();
}

function base_path($path)
{
    return BASE_PATH . $path;
}

function view($view, $attributes = [])
{
    extract($attributes);
    require base_path("views/{$view}.view.php");
}

function isUri($uri)
{
    return $_SERVER['REQUEST_URI'] === $uri;
}

function previousUrl()
{
    return $_SERVER['HTTP_REFERER'];
}

function currentUri()
{
    return parse_url($_SERVER['REQUEST_URI'])['path'];
}

function matchError($name, $value, $pattern, &$errors, $message)
{
    if (! preg_match($pattern, $value)) {
        $errors[$name] = $message;
    }
}

function redirect($location)
{
    header("Location: {$location}");
    exit();
}

/**
 * Session helper functions
 * */

function flash($key, $value)
{
    $_SESSION['_flash'][$key] = $value;
}

function unflash()
{
    unset($_SESSION['_flash']);
}

function get($key, $default = null)
{
    return $_SESSION['_flash'][$key] ?? $_SESSION[$key] ?? $default;
}

function old($key, $default = '')
{
    return get('old')[$key] ?? $default;
}
