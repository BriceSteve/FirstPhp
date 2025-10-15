<?php

use Core\Response;
use Core\Database;
use Core\App;


$db = App::resolve(Database::class);
$currentUserId = 0;

//ici on selectionne les notes de l'utilisateur courant authentifier
$note = $db->query("select * from notes where id = :id", [
   'id' => $_GET['id']
])->findOrFail();

authorize($currentUserId == $note['user_id']);


view('notes/edit.view.php', [
   'heading' => 'Edit a note',
   'errors' => [],
   'note' => $note
]);
