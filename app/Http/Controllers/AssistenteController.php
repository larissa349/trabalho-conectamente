<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AssistenteController extends Controller
{
    public function index()
    {
        return view('assistente.index');
    }

    public function enviar(Request $request)
    {
        $mensagem = $request->mensagem;

        $resposta = "Olá! Sou o assistente IA da ConectaMente 💜";

        if ($mensagem == "ansioso") {
            $resposta = "Tente respirar fundo e descansar um pouco.";
        }

        if ($mensagem == "cansado") {
            $resposta = "Você precisa descansar e cuidar da sua mente.";
        }

        if ($mensagem == "feliz") {
            $resposta = "Que bom 😊 Continue assim!";
        }

        return view('assistente.index', compact('resposta'));
    }
}