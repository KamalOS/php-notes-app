<?php

namespace Http\Forms;

use Core\Validator;
use Http\Forms\Form;

class LoginForm extends Form
{
    // declaring new object attributes in construct parameters [php8]
    public function __construct($attributes)
    {
        parent::__construct($attributes);

        if (!Validator::email($attributes['email'])) {
            $this->errors['email'] = 'Please provide a valid email address.';
        }
        
        if (!Validator::string($attributes['password'])) {
            $this->errors['password'] = 'Please provide a valid password.';
        }
    }
}
