<?php

use Core\App;
use Core\Database;
use Core\Session;

$notes = App::resolve(Database::class)->query('SELECT * FROM notes WHERE user_id = :user_id', [
    ':user_id' => Session::get('user')['id']
])->get();

view('notes/index.view.php', [
    'heading' => 'My Notes',
    'notes' => $notes
]);
