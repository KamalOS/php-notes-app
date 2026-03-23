<?php

use Core\Authenticator;
use Core\User;
use Http\Forms\RegisterForm;


$form = RegisterForm::validate($attributes = [
    'email' => $_POST['email'],
    'password' => $_POST['password']
]);

$user = new User($attributes);

if ($user->exist()) {
    $form->error(
        'email',
        'Email already registred.'
    )->throw();
}

$id = $user->save();

(new Authenticator)->login([
    'id' => $id,
    'email' => $attributes['email']
]);

redirect('/');
