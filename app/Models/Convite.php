<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Convite extends Model
{
    protected $table = 'convites';

    protected $primaryKey = 'id_convite';

    protected $fillable = [
        'titulo',
        'texto',
        'assinatura',
        'escritor'
    ];


    // Relacionamento 1:N.
    // Vários convites podem ser elaborados por um usuário.
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'escritor',
            'id_usuario'
        );
    }
}