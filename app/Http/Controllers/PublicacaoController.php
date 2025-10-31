<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Curtida;
use App\Models\Like;
use App\Models\Deslike;
use App\Models\Publicacao;

class PublicacaoController extends Controller
{
    public function index()
    {
        $likequant= Like::count();
        $likequantUser= Like::where('user_id', auth()->id())->count();
        $deslikequant= Deslike::count();
        $deslikequantUser= Deslike::where('user_id', auth()->id())->count();
        $publicacoes = Publicacao::all();

        // Envia para a view 'dashboard.blade.php'
        return view('index', compact('publicacoes','likequant', 'deslikequant','likequantUser','deslikequantUser'));
    }

    public function like(Publicacao $publicacao)
    {
        $user = auth()->user();
        if ($publicacao->likes()->where('user_id', $user->id)->exists()) {
            $publicacao->likes()->where('user_id', $user->id)->delete();
        } else {
            if ($publicacao->deslikes()->where('user_id', $user->id)->exists()) {
                $publicacao->deslikes()->where('user_id', $user->id)->delete();
            }
            $publicacao->likes()->create(['user_id' => $user->id]);
        }



        return back();
    }

    
    public function deslike(Publicacao $publicacao)
    {
        $user = auth()->user();

        if ($publicacao->deslikes()->where("user_id", $user->id)->exists()) {
            $publicacao->deslikes()->where("user_id", $user->id)->delete();
        }else {
            if($publicacao->likes()->where("user_id", $user->id)->exists()){
                $publicacao->likes()->where("user_id", $user->id)->delete();
        }
           $publicacao->deslikes()->create(['user_id'=> $user->id]);
        }

        return back();
    }

 
}
