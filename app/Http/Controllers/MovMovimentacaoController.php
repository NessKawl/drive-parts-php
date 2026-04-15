<?php

namespace App\Http\Controllers;

use App\Models\MovMovimentacao;
use Illuminate\Http\Request;

class MovMovimentacaoController
{
    //

    public function movimentacoes()
    {
        $movimentacoes = MovMovimentacao::all();
        return view("welcome", ["movimentacoes" => $movimentacoes]);

    }
}
