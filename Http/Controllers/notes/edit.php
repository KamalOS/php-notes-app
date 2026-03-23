<?php

use Core\Session;
use Http\Forms\NoteForm;

if (empty($_GET)) {
    abort();
}

$note = NoteForm::authorize($_GET['id']);

view('notes/edit.view.php', [
    'heading' => 'Edit Note',
    'note' => $note,
    'errors' => Session::get('errors', [])
]);

