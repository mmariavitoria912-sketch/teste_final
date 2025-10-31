<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deslike extends Model
{
    //
    protected $table = 'deslikes'; 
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
