<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aluno extends Model
{
    protected $table = 'alunos';

    protected $primaryKey = 'id_aluno';

    protected $fillable = [
        'nome',
        'matricula',
        'foto',
        'id_turma'
    ];


    // Relacionamento 1:N.
    // Vários alunos pertencem a uma turma.
    public function turma(): BelongsTo
    {
        return $this->belongsTo(
            Turma::class,
            'id_turma',
            'id_turma'
        );
    }


    // Relacionamento 1:N.
    // Um aluno possui várias observações.
    public function observacoes(): HasMany
    {
        return $this->hasMany(
            Observacao::class,
            'id_aluno',
            'id_aluno'
        );
    }


    // Relacionamento 1:N.
    // Um aluno pode possuir vários chamados.
    public function chamados(): HasMany
    {
        return $this->hasMany(
            Chamado::class,
            'id_aluno',
            'id_aluno'
        );
    }
}