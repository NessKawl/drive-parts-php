<?php

use App\Http\Controllers\MovMovimentacaoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MovMovimentacaoController::class, 'movimentacoes']);
