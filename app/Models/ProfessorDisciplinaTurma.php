<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfessorDisciplinaTurma extends Model
{
    protected $table = 'professor_disciplina_turma';

    protected $primaryKey = 'id_professor_disciplina_turma';

    protected $fillable = [
        'id_disciplina',
        'id_turma',
        'id_professor'
    ];

    // O vínculo pertence a uma disciplina.
    public function disciplina(): BelongsTo
    {
        return $this->belongsTo(
            Disciplina::class,
            'id_disciplina',
            'id_disciplina'
        );
    }

    // O vínculo pertence a uma turma.
    public function turma(): BelongsTo
    {
        return $this->belongsTo(
            Turma::class,
            'id_turma',
            'id_turma'
        );
    }

    // O vínculo pertence a um professor.
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_professor',
            'id_usuario'
        );
    }
}