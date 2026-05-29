<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MetaController extends Controller
{
    public function index()
    {
        $metas = [
            [
                'titulo' => 'Estudar Laravel',
                'status' => 'Em andamento'
            ],

            [
                'titulo' => 'Finalizar Projeto',
                'status' => 'Concluído'
            ],

            [
                'titulo' => 'Treinar JavaScript',
                'status' => 'Pendente'
            ]
        ];

        return view('metas', compact('metas'));
    }

    public function store(Request $request)
    {
        return redirect('/metas');
    }
}