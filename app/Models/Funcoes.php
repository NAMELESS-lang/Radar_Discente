<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Funcoes extends Model
{
    protected $table = 'funcoes';

    protected $primaryKey = 'id_funcao';

    protected $fillable = [
        'nome',
        'administrador'
    ];

    protected $casts = [
        'administrador' => 'boolean'
    ];

    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(
            Usuario::class,
            'usuario_funcoes',
            'id_funcao',
            'id_usuario'
        )->withTimestamps();
    }
}