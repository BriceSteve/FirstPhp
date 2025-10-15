<?php

use Core\Validator;
use Core\Database;
use Core\App;
//pour appeller la fonction associer du service container a la cle (Database::core).
$db = App::resolve(Database::class);
$errors = [];

if (! Validator::string($_POST['body'])) {
    $errors['body'] = 'A Body is required';
}
if (! Validator::string($_POST['body'], 1, 1000)) {
    $errors['body'] = 'the Body can not be more than 1,000 characters';
}
if (!empty($errors)) {
    //validation issues
    return view('notes/create.view.php', [
        'errors' => $errors
    ]);
    //here we type return to end the execution of the script
}
$db->query('INSERT INTO notes(body, user_id) VALUES (:body, :user_id)', [
    'body' => $_POST['body'],
    'user_id' => 1
]);
header('location:/notes');
die();
