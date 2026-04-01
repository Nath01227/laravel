<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Aluno extends Controller
{
    function show(){
        $alunos = [
            (object) ['nome'=>'Seleide', 'telefone'=>'123', 'email'=>'seleid3@gmail.com'],
            (object) ['nome'=>'Jurema', 'telefone'=>'321', 'email'=>'jujuremis@gmail.com'],
            (object) ['nome'=>'Fatima', 'telefone'=>'213', 'email'=>'fatiminha@gmail.com'],
        ];

        return view('aluno', compact('alunos'));
    }
}
