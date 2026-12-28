<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carrinho;

class CarrinhoController extends Controller
{
    public function show(Request $request){
        $carrinho = Carrinho::where("user_id", $request->user()->id)
        ->where('pago', false)
        ->first();

        return response()->json(['carrinho' => $carrinho]);
    }

    public function store(Request $request){

        $carrinho = Carrinho::firstOrCreate(
            ['user_id' => $request->user()->id, 'pago' => false], 
            ['total_price' => 0]
        );

        return response()->json(['carrinho', $carrinho]);
    }

    public function pagar(Request $request)
    {
        $carrinho = Carrinho::where('user_id', $request->user()->id)
            ->where('pago', false)
            ->firstOrFail();

        abort_if(!$carrinho->linhas()->exists(), 422, 'Carrinho vazio');

        $carrinho->update(['pago' => true]);

        return response()->json(['carrinho' => $carrinho->load('linhas.pratos')]);
    }
}
