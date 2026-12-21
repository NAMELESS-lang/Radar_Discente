<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfessorDisciplinaTurma extends Model
{
    protected $table = 'professor_disciplina_turma';
        
    protected $primaryKey = 'id_professor_disciplina_turma';

    protected $fillable = [
        'id_discplina',
        'id_turma',
        'id_usuario'
        ];

    // Define o relacionamento 1:N da tabela associativa com disciplina
    public function Disciplina(): BelongsTo
    {
        return $this->BelongsTo(Disciplina::class, 'id_discplina','id_disciplina');
    }

    // Define o relacionamento 1:N da tabela associativa com turma
    public function Turma(): BelongsTo
    {
        return $this->BelongsTo(Turma::class, 'id_turma','id_turma');
    }

    // Define o relacionamento 1:N da tabela associativa com usuario
    public function Usuario(): BelongsTo
    {
        return $this->BelongsTo(Usuario::class, 'id_usuario','id_usuario');
    }
    
}
