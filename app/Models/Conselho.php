<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Conselho extends Model
{
    protected $table = 'conselhos';

    protected $primaryKey = 'id_conselho';

    protected $fillable = [
        'data',
        'introducao',
        'apontamentos_gerais',
        'fechamento',
        'id_usuario'
    ];

    protected $casts = [
        'data' => 'date:Y-m-d'
    ];


    // Relacionamento 1:N.
    // Vários conselhos podem ser registrados por um usuário.
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario',
            'id_usuario'
        );
    }
}