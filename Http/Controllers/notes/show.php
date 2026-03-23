<?php

use Http\Forms\NoteForm;

$note = NoteForm::authorize($_GET['id']);

view('notes/show.view.php', [
    'heading' => 'Note',
    'note' => $note
]);
