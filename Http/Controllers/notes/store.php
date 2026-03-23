<?php

use Core\App;
use Core\Database;
use Core\Session;
use Http\Forms\NoteForm;

$body = $_POST['body'];

NoteForm::validate([
    'body' => $body,
]);

App::resolve(Database::class)->query('INSERT INTO notes(body, user_id) VALUES (:body, :user_id)', [
    'body' => $body,
    'user_id' => Session::get('user')['id']
]);

redirect('/notes');
