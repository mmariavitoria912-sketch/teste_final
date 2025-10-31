<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Publicacao;

class HomeController extends Controller
{
    //
    public function home()
    {
        $publicacoes = Publicacao::all();
        return view('home.home', compact ('publicacoes')); 
    }  
}
