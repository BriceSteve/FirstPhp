<?php

namespace Core;

use Core\Middleware\Auth;
use Core\Middleware\Guest;
use Core\Middleware\Middleware;

class Router
{
    protected $routes = [];

    public function add($method, $uri, $controller)
    {
        $this->routes[] = [
            "uri" => $uri,
            "method" => $method,
            "controller" => $controller,
            'middleware' => null
        ];
        return $this;
    }

    public function get($uri, $controller)
    {
        return $this->add("GET", $uri, $controller);
    }

    public function post($uri, $controller)
    {
        return $this->add("POST", $uri, $controller);
    }

    public function delete($uri, $controller)
    {
        return $this->add("DELETE", $uri, $controller);
    }

    public function PATCH($uri, $controller)
    {
        return $this->add("PATCH", $uri, $controller);
    }

    public function put($uri, $controller)
    {
        return $this->add("PUT", $uri, $controller);
    }

    public function only($key)
    {   //We add the middleware to the current registered route witch is also the last route
        $this->routes[array_key_last($this->routes)]['middleware'] = $key;
    }

    public function route($uri, $method)
    {
        foreach ($this->routes as $route) {
            if ($route["uri"] == $uri && $route["method"] == strtoupper($method)) {
                //Apply the middleware
                Middleware::resolve($route['middleware']);
                return require base_path("Http/controllers/{$route['controller']}");
            }
        }
        $this->abort();
    }

    public function abort($code = 404)
    {
        http_response_code($code);
        //require "view/{$code}.php";
        view("{$code}.php");
        die(); //Equivalent to exit 
    }
}




 //$routes = require base_path('routes.php');
 //dd($routes);
 //$routes = require ('routes.php');

 //$uri = parse_url($_SERVER['REQUEST_URI'])['path'];
/*
function routeToController($uri, $routes)
{  //Si la cle existe dans le router on renvoie la vue corespondante
    //sinon on abort() 
    if (array_key_exists($uri, $routes)) {
        require $routes[$uri];
    } else {
        abort();
    }
}
function abort($code = 404)
{
    http_response_code($code);
    //require "view/{$code}.php";
    view ("{$code}.php");
    die(); //Equivalent to exit 
}

routeToController($uri, $routes);*/