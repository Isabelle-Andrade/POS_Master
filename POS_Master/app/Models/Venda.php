<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Acessorio; // ← adicione este use

class Venda extends Model
{
    protected $fillable = [
        'acessorio_id',
        'compatibilidade',
        'cor',
        'material',
        'garantia_estendida',
        'tipos',
    ];

    // renomeado de produto() para acessorio()
    public function acessorio()
    {
        return $this->belongsTo(Acessorio::class);
    }
}