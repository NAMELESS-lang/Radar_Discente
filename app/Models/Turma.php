<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Turma extends Model
{
    protected $table = 'turmas';

    protected $primaryKey = 'id_turma';

    protected $fillable = [
        'nome',
        'numero',
        'id_curso',
        'id_conselheiro',
        'id_instituicao_ensino'
    ];


    // Relacionamento 1:N.
    // Várias turmas pertencem a um curso.
    public function curso(): BelongsTo
    {
        return $this->belongsTo(
            Curso::class,
            'id_curso',
            'id_curso'
        );
    }


    // Uma turma possui um conselheiro.
    public function conselheiro(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_conselheiro',
            'id_usuario'
        );
    }


    // Relacionamento 1:N.
    // Uma instituição possui várias turmas.
    public function instituicaoEnsino(): BelongsTo
    {
        return $this->belongsTo(
            InstituicaoEnsino::class,
            'id_instituicao_ensino',
            'id_instituicao_ensino'
        );
    }


    // Relacionamento 1:N.
    // Uma turma possui vários alunos.
    public function alunos(): HasMany
    {
        return $this->hasMany(
            Aluno::class,
            'id_turma',
            'id_turma'
        );
    }


    // Relacionamento 1:N.
    // Uma turma possui vários vínculos entre
    // professores e disciplinas.
    public function professoresDisciplinas(): HasMany
    {
        return $this->hasMany(
            ProfessorDisciplinaTurma::class,
            'id_turma',
            'id_turma'
        );
    }
}