<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curtida extends Model
{
    use HasFactory;

    protected $table = 'curtida';
    protected $fillable = ['likes', 'deslikes', 'publicacao_id'];

    public function publicacao()
    {
        return $this->belongsTo(Publicacao::class, 'publicacao_id');
    }

    public $timestamps = false; // se sua tabela não tem created_at/updated_at
}
