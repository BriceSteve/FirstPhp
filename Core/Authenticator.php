<?php

namespace Core;

class Authenticator
{
    
    public function attempt($email, $password)
    {
        //Match the credentials
        $user = App::resolve(Database::class)->query('select * from users where email = :email', [
            'email' => $email
        ])->find();


        if ($user) {
            if (password_verify($password, $user['password'])) {
                $this->login([
                    'email' => $email
                ]);
                return true;
            }
        }
        return false;
    }


    public function login($user)
    {
        $_SESSION['user'] = [
            'email' => $user['email']
        ];
        //On regenere la session lorsque un utilisateur se reconnecte
        session_regenerate_id(true);
    }

    public function logout()
    { //Destroy session and corresponding cookie when log out a user
        Session::destroy();
    }
}
