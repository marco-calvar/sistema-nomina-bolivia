<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';
    protected $fillable = ['nombre', 'descripcion'];

    public function permisos()
    {
        return $this->belongsToMany(Permiso::class, 'role_permiso');
    }

    public function usuarios()
    {
        return $this->hasMany(User::class, 'role_id');
    }

    public function tienePermiso($permiso)
    {
        return $this->permisos()->where('nombre', $permiso)->exists();
    }
}
