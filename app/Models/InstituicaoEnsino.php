<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InstituicaoEnsino extends Model
{
    protected $table = 'instituicao_ensino';

    protected $primaryKey = 'id_instituicao_ensino';

    protected $fillable = [
        'nome',
        'logo'
    ];


    // Representa a relação 1:N.
    // Uma instituição possui vários usuários.
    public function usuarios(): HasMany
    {
        return $this->hasMany(
            Usuario::class,
            'id_instituicao_ensino',
            'id_instituicao_ensino'
        );
    }


    // Representa a relação 1:N.
    // Uma instituição possui várias turmas.
    public function turmas(): HasMany
    {
        return $this->hasMany(
            Turma::class,
            'id_instituicao_ensino',
            'id_instituicao_ensino'
        );
    }
}