<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FechamentoSemestral extends Model
{
    protected $table = 'fechamentos_semestrais';

    protected $primaryKey = 'id_fechamento_semestral';

    protected $fillable = [
        'ano',
        'numero_semestre'
    ];

      protected $casts = [
        'data_inicio' => 'date:Y-m-d',
        'data_fim' => 'date:Y-m-d'
    ];

     // Relacionamento 1:N.
    // Vários Fechamentos Semestrais podem ser registrados por um usuário.
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario',
            'id_usuario'
        );
    }
}
