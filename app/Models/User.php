<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'tb_user';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama_user',
        'password',
        'id_role',
        'is_active',
        'last_login',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'last_login' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Relasi ke Role
    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }

    // Helper methods
    public function hasMenuAccess(string $menu): bool
    {
        if ($menu === 'expense') {
            return true;
        }

        return in_array($menu, $this->role->menu_access ?? []);
    }

    public function getMenuAccess(): array
    {
        $menus = $this->role->menu_access ?? [];

        if (!in_array('expense', $menus)) {
            $menus[] = 'expense';
        }

        return $menus;
    }

    public function canUpload(): bool
    {
        return $this->role->can_upload ?? false;
    }

    public function canManageAccess(): bool
    {
        return $this->role->can_manage_access ?? false;
    }

    public function isAdmin(): bool
    {
        return $this->role->nama_role === 'Administrator';
    }
}