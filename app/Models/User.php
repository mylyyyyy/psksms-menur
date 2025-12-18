<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user'; // Custom PK
    public $timestamps = false; // Matikan karena tabelmu cuma punya created_at

    protected $fillable = [
        'nama',
        'username',
        'password',
        'role', // enum: admin, staf
        'created_at',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed', // Agar otomatis support hashing
    ];
}