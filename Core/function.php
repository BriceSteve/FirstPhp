<?php

use Core\Response;

function urlIs(string $value): bool
{
    $pattern = $_SERVER['REQUEST_URI'];
    return $pattern == $value;
}

function dd($value)
{
    echo "<pre>";
    var_dump($value);
    echo "</pre>";
    die(); // exit the script
}

function authorize($condition, $status = Response::FORBIDDEN)
{
    if (! $condition) {
        abort($status);
    }
}

function abort($code = 404)
{
    http_response_code($code);
    //require "view/{$code}.php";
    view("{$code}.php");
    die(); //Equivalent to exit 
}

function base_path($path)
{
    return BASE_PATH . $path;
}

function view($path, array $attributes = [])
{
    extract($attributes);
    require base_path("view/{$path}");
}

function redirect($path)
{
    header("location:{$path}");
    exit(); //on arrete l'execution du script
}

function old($key, $default = ""){
    return Core\Session::get('old')[$key] ?? $default;
}
/*function login($user)
{
    $_SESSION['user'] = [
        'email' => $user['email']
    ];
    //On regenere la session lorsque un utilisateur se reconnecte
    session_regenerate_id(true);
}

function logout()
{ //Destroy session and corresponding cookie when log out a user
    $_SESSION = [];
    session_destroy();

    $params = session_get_cookie_params();
    setcookie('PHPSESSID', "", time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}*/
