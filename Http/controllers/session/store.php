<?php

use Core\Authenticator;
use Core\Session;
use Http\Forms\LoginForm;

var_dump('I have been posted');
$email = $_POST['email'];
$password = $_POST['password'];

$form = new LoginForm();
//log the user if the credentials match.

if ($form->validate($email, $password)) {

    // We have a user, but we dont'know if the password provided matches what we have in the database.
    if ((new Authenticator)->attempt($email, $password)) {
        redirect('/');
    }

    $form->error('email', 'No matching account found for this email address and password');
}

Session::flash('errors', $form->errors());
Session::flash('old', [
    'email' => $_POST['email']
]);
return redirect('/login');


// return view('session/create.view.php', [
//     'errors' => $form->errors()
// ]);
