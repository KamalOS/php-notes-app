<?php

namespace Core;

class User
{
    public function __construct(private array $attributes)
    {
    }

    public function exist()
    {
        $user = App::resolve(Database::class)->query('SELECT * FROM users WHERE email = :email', [
            ':email' => $this->attributes['email']
        ])->find();
        
        return (bool)$user;
    }

    public function save()
    {
        $db = App::resolve(Database::class);
        $db->query('INSERT INTO users(email, password) VALUES(:email, :password)', [
            ':email' => $this->attributes['email'],
            ':password' => password_hash($this->attributes['password'], PASSWORD_BCRYPT)
        ]);
        return $db->lastInsertId();
    }
}


