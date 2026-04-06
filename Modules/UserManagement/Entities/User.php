<?php

namespace Modules\UserManagement\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Model
{
    use HasFactory;

    protected $table = 'savsoft_users';

    protected $fillable = ['first_name', 'last_name'];

    protected static function newFactory()
    {
        return \Modules\UserManagement\Database\factories\UserFactory::new();
    }
}