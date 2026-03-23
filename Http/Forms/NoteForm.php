<?php

namespace Http\Forms;

use Core\App;
use Core\Database;
use Core\Session;
use Core\Validator;
use Http\Forms\Form;

class NoteForm extends Form
{
    public function __construct($attributes)
    {
        parent::__construct($attributes);

        if (!Validator::string($attributes['body'], 5, 1000)) {
            $this->errors['body'] = 'A body of at most 1,000 character is required!';
        }
    }

    public static function authorize($id)
    {
        $note = App::resolve(Database::class)->query('SELECT * FROM notes WHERE id = :id', [
            ':id' => $id
        ])->findOrFail();

        authorize($note['user_id'] == Session::get('user')['id']);

        return $note;
    }
}


