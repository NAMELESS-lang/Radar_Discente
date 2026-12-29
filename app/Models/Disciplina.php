<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Disciplina extends Model
{
    protected $table = 'disciplinas';

    protected $primaryKey = 'id_disciplina';

    protected $fillable = [
        'nome'
    ];

    // Relacionamento 1:N.
    // Uma disciplina pode ter várias observações.
    public function observacoes(): HasMany
    {
        return $this->hasMany(
            Observacao::class,
            'id_disciplina',
            'id_disciplina'
        );
    }
}