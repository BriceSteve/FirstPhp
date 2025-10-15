<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);
//Database::class give us a string containing the default namespace path to the class
$currentUserId = 1;


$note = $db->query("select * from notes where id = :id", [
    'id' => $_POST['id']
])->findOrFail();

authorize($note['user_id'] == $currentUserId);
$db->query('delete from notes where id = :id', [
    'id' => $_POST['id']
]);
header('location: /notes'); //rediriger vers '/notes'
exit();
