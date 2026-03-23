<?php

use Core\Authenticator;
use Http\Forms\LoginForm;

$form = LoginForm::validate($attributes = [
    'email' => $_POST['email'],
    'password' => $_POST['password']
]);

$signedIn = (new Authenticator)->attempt(
    $attributes['email'],
    $attributes['password']
);

if (! $signedIn) {
    $form->error(
        'general',
        'No matching account found for that email address and password.'
    )->throw();
}

redirect('/');

// Notice:
// Applying PRG Pattern (POST-Redirect-GET) instead of returning a view
// returning a view may risk of duplicate form submission (Firefox when page refresh)
// Also adds POST path to history in some browsers
// So how we can send errors? -> Actually, $_SESSION is the standard practice, but need to be flashed (to not persist)
