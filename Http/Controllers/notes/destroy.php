<?php

use Core\App;
use Core\Database;
use Http\Forms\NoteForm;

$id = $_POST['id'];

NoteForm::authorize($id);

App::resolve(Database::class)->query('DELETE FROM notes WHERE id = :id', [
    ':id' => $id
]);

redirect('/notes');
