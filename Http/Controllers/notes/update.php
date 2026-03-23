<?php

use Core\App;
use Core\Database;
use Http\Forms\NoteForm;

if (empty($_POST)) {
    abort();
}

$id = $_POST['id'];
$body = $_POST['body'];

NoteForm::authorize($id);

NoteForm::validate([
    'body' => $body,
]);

App::resolve(Database::class)->query('UPDATE notes SET body = :body WHERE id = :id', [
    'id' => $id,
    'body' => $body,
]);

redirect('/notes');
