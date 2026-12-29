<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Observacao extends Model
{
    protected $table = 'observacoes';

    protected $primaryKey = 'id_observacao';

    protected $fillable = [
        'descricao',
        'data',
        'id_aluno',
        'id_observador',
        'id_disciplina'
    ];

    protected $casts = [
        'data' => 'date:Y-m-d'
    ];


    // Relacionamento 1:N.
    // Várias observações pertencem a um aluno.
    public function aluno(): BelongsTo
    {
        return $this->belongsTo(
            Aluno::class,
            'id_aluno',
            'id_aluno'
        );
    }


    // Relacionamento 1:N.
    // Várias observações são registradas por um usuário.
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_observador',
            'id_usuario'
        );
    }

    // Relacionamento N:1.
    // Várias observações pertencem a uma disciplina.
    public function disciplina(): BelongsTo
    {
        return $this->belongsTo(
            Disciplina::class,
            'id_disciplina',
            'id_disciplina'
        );
    }
}