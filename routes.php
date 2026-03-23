<?php

$router->get('/', 'index.php');
$router->get('/about', 'about.php');
$router->get('/contact', 'contact.php');

// show all notes
$router->get('/notes', 'notes/index.php')->only('auth');

// show signle note
$router->get('/note', 'notes/show.php')->only('auth');

// delete notes
$router->delete('/note', 'notes/destroy.php')->only('auth');

// edit notes
$router->get('/note/edit', 'notes/edit.php')->only('auth');
$router->patch('/note', 'notes/update.php')->only('auth');

// create notes
$router->get('/notes/create', 'notes/create.php')->only('auth');
$router->post('/notes', 'notes/store.php')->only('auth');

// register
$router->get('/register', 'registration/create.php')->only('guest');
$router->post('/register', 'registration/store.php')->only('guest');

// login
$router->get('/login', 'session/create.php')->only('guest');
$router->post('/session', 'session/store.php')->only('guest');

// logout
$router->delete('/logout', 'session/destroy.php')->only('auth');
