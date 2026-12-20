<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Curso extends Model
{
    protected $table = 'cursos';

    protected $primaryKey = 'id_curso';

    protected $fillable = [
        'nome',
        'id_coordenador'
    ];


    // Relacionamento 1:1.
    // Um curso possui um coordenador.
    public function coordenador(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_coordenador',
            'id_usuario'
        );
    }


    // Relacionamento 1:N.
    // Um curso possui várias turmas.
    public function turmas(): HasMany
    {
        return $this->hasMany(
            Turma::class,
            'id_curso',
            'id_curso'
        );
    }
}