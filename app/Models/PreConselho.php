<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PreConselho extends Model
{
    protected $table = 'pre_conselhos';

    protected $primaryKey = 'id_pre_conselho';

    protected $fillable = [
        'data',
        'comentarios',
        'encaminhamentos',
        'id_usuario'
    ];

    protected $casts = [
        'data' => 'date:Y-m-d'
    ];


    // Relacionamento 1:N.
    // Vários pré-conselhos podem ser registrados por um usuário.
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario',
            'id_usuario'
        );
    }
}