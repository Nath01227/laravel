<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Produto extends Controller
{
  
    function listar(){
        $produtos = [
            "Produto1" => ["id"=>1, "nome"=>"computador", "preco"=>2000],
            "Produto2" => ["id"=>2, "nome"=>"notebook", "preco"=>3500],
            "Produto3" => ["id"=>3, "nome"=>"teclado", "preco"=>150],
            "Produto4" => ["id"=>4, "nome"=>"mouse", "preco"=>80],
            "Produto5" => ["id"=>5, "nome"=>"monitor", "preco"=>900],
            "Produto6" => ["id"=>6, "nome"=>"impressora", "preco"=>600],
            "Produto7" => ["id"=>7, "nome"=>"scanner", "preco"=>450],
            "Produto8" => ["id"=>8, "nome"=>"webcam", "preco"=>120],
            "Produto9" => ["id"=>9, "nome"=>"fone de ouvido", "preco"=>200],
            "Produto10" => ["id"=>10, "nome"=>"caixa de som", "preco"=>300],
            "Produto11" => ["id"=>11, "nome"=>"tablet", "preco"=>1500],
            "Produto12" => ["id"=>12, "nome"=>"smartphone", "preco"=>2500],
            "Produto13" => ["id"=>13, "nome"=>"carregador", "preco"=>90],
            "Produto14" => ["id"=>14, "nome"=>"cabo usb", "preco"=>30],
            "Produto15" => ["id"=>15, "nome"=>"hd externo", "preco"=>400],
            "Produto16" => ["id"=>16, "nome"=>"ssd", "preco"=>500],
            "Produto17" => ["id"=>17, "nome"=>"memoria ram", "preco"=>350],
            "Produto18" => ["id"=>18, "nome"=>"placa de video", "preco"=>1800],
            "Produto19" => ["id"=>19, "nome"=>"fonte", "preco"=>250],
            "Produto20" => ["id"=>20, "nome"=>"gabinete", "preco"=>300],
            "Produto21" => ["id"=>21, "nome"=>"roteador", "preco"=>220]
        ];
        return view('estoque', ["produtos"=>$produtos]);
    }
}



