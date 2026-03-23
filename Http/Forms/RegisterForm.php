<?php

namespace Http\Forms;

use Core\Validator;
use Http\Forms\Form;

class RegisterForm extends Form
{
    public function __construct($attributes)
    {
        parent::__construct($attributes);

        if (!Validator::email($attributes['email'])) {
            $this->errors['email'] = 'Please provide a valid email address.';
        }

        if (!Validator::string($attributes['password'], 7, 255)) {
            $this->errors['password'] = 'Please provide a password of at least seven characters.';
        }
    }

}


