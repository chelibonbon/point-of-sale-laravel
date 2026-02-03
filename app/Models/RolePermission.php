<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RolePermission extends Model
{
    use HasFactory;

    protected $fillable = ['role_name', 'permissions'];

    protected $casts = [
        'permissions' => 'array',
    ];
}
