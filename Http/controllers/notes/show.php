<?php

use Core\Response;
use Core\Database;
use Core\App;


$db = App::resolve(Database::class);
$currentUserId = 1;

//ici on selectionne les notes de l'utilisateur courant authentifier
$note = $db->query("select * from notes where id = :id", [
    'id' => $_GET['id']
])->findOrFail();

authorize($currentUserId == $note['user_id']);

if ($note['user_id'] !== $currentUserId) {
    abort(Response::FORBIDDEN); //Unauthorised

}
$heading = "Note";
//transmission des donne a la vue
view('notes/show.view.php', [
    'heading' => $heading,
    'note' => $note
]);

// je dois souvent penser a separer la logique relative a mon application dans differentes classe