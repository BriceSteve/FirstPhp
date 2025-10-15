<?php

use Core\Validator;
use Core\Database;
use Core\App;


$db = App::resolve(Database::class);
$errors = [];
$currentUserId = 14;

//Find the corresponding note

$note = $db->query("select * from notes where id = :id", [
    'id' => $_POST['id']
])->findOrFail();

//authorize that the current user can edit the note

authorize($currentUserId == $note['user_id']);

//Validate the form

if (! Validator::string($_POST['body'])) {
    $errors['body'] = 'A Body is required';
}
if (! Validator::string($_POST['body'], 1, 1000)) {
    $errors['body'] = 'the Body can not be more than 1,000 characters';
}


//if no validation errors, update the record in the notes database

if (count($errors)) {
    return view('notes/edit.view.php', [
        'heading' => 'Edit a note',
        'errors' => $errors,
        'note' => $note
    ]);
}

$db->query('update notes set body = :body where id = :id', [
    'id' => $_POST['id'],
    'body' => $_POST['body']
]);

//redirect the user

header('location:/notes');
//not forget to die the script
die();
