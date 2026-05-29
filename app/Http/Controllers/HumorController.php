<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Humor;

class HumorController extends Controller
{
    public function index()
    {
        $humores = Humor::latest()->get();

        return view('controle-emocional', compact('humores'));
    }

    public function store(Request $request)
    {
        Humor::create([
            'nome' => $request->nome,
            'emocao' => $request->emocao,
        ]);

        return redirect('/controle-emocional');
    }
}