<?php
/* 
return $routes = [
    '/' => base_path('controllers/index.php'),
    '/about' => base_path('controllers/about.php'),
    '/notes' => base_path('controllers/notes/index.php'),
    '/note' => base_path('controllers/notes/show.php'),
    '/notes/create' => base_path('controllers/notes/create.php'),
    '/contact' => base_path('controllers/contact.php'),
];*/
//Ici on enregistre nos differentes routes 
$router->get('/', 'index.php');
$router->get('/about', 'about.php');
$router->get('/contact', 'contact.php');



$router->get('/notes', 'notes/index.php')->only('auth');
$router->get('/note', 'notes/show.php');
$router->get('/notes/create', 'notes/create.php');

$router->get('/note/edit', 'notes/edit.php');
$router->patch('/note', 'notes/update.php');

$router->post('/notes', 'notes/store.php');
$router->delete('/note', 'notes/destroy.php');

$router->get('/register', 'registration/create.php')->only('guest');
$router->post('/register', 'registration/store.php')->only('guest');

$router->get('/login', 'session/create.php')->only('guest');
$router->post('/session', 'session/store.php')->only('guest');
$router->delete('/session', 'session/destroy.php')->only('auth');