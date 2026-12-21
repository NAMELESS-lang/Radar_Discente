<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';

    protected $primaryKey = 'id_usuario';

    protected $fillable = [
        'nome',
        'email',
        'senha',
        'id_instituicao_ensino'
    ];

    protected $hidden = [
        'senha',
        'remember_token'
    ];

    protected $casts = [
        'senha' => 'hashed',
        'email_verified_at' => 'datetime'
    ];


    // Informa ao Laravel qual coluna armazena a senha
    public function getAuthPasswordName(): string
    {
        return 'senha';
    }


    // Relacionamento N:N.
    // Vários usuários exercem várias funções.
    public function funcoes(): BelongsToMany
    {
        return $this->belongsToMany(
            Funcoes::class,
            'usuario_funcoes',
            'id_usuario',
            'id_funcao'
        )->withTimestamps();
    }

<<<<<<< HEAD

    // Relacionamento 1:N.
    // Um usuário pertence a uma instituição de ensino.
    public function instituicaoEnsino(): BelongsTo
=======
    // Um usuário possui várias observações
    public function Observacao(): HasMany
>>>>>>> funcionalidade_pre_conselho
    {
        return $this->belongsTo(
            InstituicaoEnsino::class,
            'id_instituicao_ensino',
            'id_instituicao_ensino'
        );
    }

<<<<<<< HEAD

    // Relacionamento 1:N.
    // Um usuário pode registrar várias observações.
    public function observacoes(): HasMany
    {
        return $this->hasMany(
            Observacao::class,
            'id_observador',
            'id_usuario'
        );
    }


    // Relacionamento 1:N.
    // Um usuário pode ser conselheiro de várias turmas.
    public function turmasComoConselheiro(): HasMany
    {
        return $this->hasMany(
            Turma::class,
            'id_conselheiro',
            'id_usuario'
        );
    }


    // Relacionamento 1:1.
    // Um usuário pode coordenar apenas um curso.
    public function cursoCoordenado(): HasOne
    {
        return $this->hasOne(
            Curso::class,
            'id_coordenador',
            'id_usuario'
        );
    }


    // Verifica se o usuário exerce alguma função administrativa
    public function eAdministrador(): bool
    {
        return $this->funcoes()
            ->where('funcoes.administrador', true)
            ->exists();
    }


    // Verifica se o usuário é conselheiro de alguma turma
    public function eConselheiro(): bool
    {
        return $this->turmasComoConselheiro()->exists();
    }
}
=======
    // Um usuário pode registrar vários pré-conselhos.
    public function preConselhos(): HasMany
    {
        return $this->hasMany(
            PreConselho::class,
            'id_usuario',
            'id_usuario'
        );
    }
}
>>>>>>> funcionalidade_pre_conselho
