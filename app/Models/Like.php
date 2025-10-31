<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    //
    protected $table = 'likes';
    protected $fillable = ['user_id','publicacao_id'];
    public $timestamps = false;

    public function publicacao()  
    {
        return $this->belongsTo(Publicacao::class, 'publicacao_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }  
} 
