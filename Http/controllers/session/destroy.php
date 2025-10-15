<?php

use Core\Authenticator;

$auth = new Authenticator();
//Log the user out

$auth->logout();

header('location:/');
exit();
