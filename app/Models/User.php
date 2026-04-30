<?php

namespace App\Models;

use App\Traits\HasTimestamp;

class User extends Model
{
    use HasTimestamp;

    public string $name;
    public string $email;
    public string $password;


    public function getId()
    {
        return uniqid();
    }
}
