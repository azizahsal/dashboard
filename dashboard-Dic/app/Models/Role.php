<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'tb_role';
    protected $primaryKey = 'id_role';

    protected $fillable = [
        'nama_role',
        'menu_access',
        'can_upload',
        'can_manage_access',
    ];

    protected $casts = [
        'menu_access' => 'array',
        'can_upload' => 'boolean',
        'can_manage_access' => 'boolean',
    ];

    // Relasi ke User
    public function users()
    {
        return $this->hasMany(User::class, 'id_role', 'id_role');
    }
}
