<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projeto extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'descricao', 'data_inicio', 'status', 'voluntario_id'];

    public function voluntario()
    {
        return $this->belongsTo(Voluntario::class);
    }
}