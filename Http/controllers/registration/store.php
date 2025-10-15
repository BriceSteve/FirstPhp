<?php

use Core\App;
use Core\Database;
use Core\Validator;

$errors = [];
$email = $_POST['email'];
$password = $_POST['password'];

//validate the form inputs.

if (!Validator::email($email)) {
    $errors['email'] = "Please provide a valid email address";
}
if (!Validator::string($password, 7, 255)) {
    $errors['password'] = "Please provide a password of at leat 7 characters";
}
if (!empty($errors)) {
    //validation issues
    return view('registration/create.view.php', [
        'errors' => $errors
    ]);
}
//check if the account already exists
$db = App::resolve(Database::class);
$user = $db->query('select * from users where email = :email', [
    'email' => $email
])->find();

if ($user) {
    //then someone with that email already exists and has an account
    //if yes, redirect to a login page.
    header('location:/');
} else {
    //if no, save one to the database, and then log the user in, and redirect.
    $db->query('insert into users (email, password) values(:email, :password)', [
        'email' => $email,
        'password' => password_hash($password, PASSWORD_BCRYPT)
    ]);

    //mark that the user has loggeg in.
    login(['email' => $email]);
    
    header('location:/');
    exit();
}
