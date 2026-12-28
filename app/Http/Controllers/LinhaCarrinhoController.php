<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Carrinho, Prato};
use App\Models\Pack;
use Illuminate\Support\Facades\DB;

class LinhaCarrinhoController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'prato_id' => 'required_without:pack_id|prohibits:pack_id|exists:pratos,id',
            'pack_id' => 'required_without:prato_id|exists:packs,id',
            'quantidade' => 'required|integer|min:1',
            'pratos' => 'required_with:pack_id|prohibits:prato_id|array',
            'pratos.*.prato_id' => 'required|distinct|exists:pratos,id',
            'pratos.*.quantidade' => 'required|integer|min:1',
        ]);

        $isPack = isset($data['pack_id']);
        $produto = $isPack
            ? Pack::findOrFail($data['pack_id'])
            : Prato::findOrFail($data['prato_id']);

        if ($isPack) {
            $total = collect($data['pratos'])->sum('quantidade');

            abort_if(
                $total > $produto->max_pratos,
                422,
                "Este pack permite no máximo {$produto->max_pratos} pratos"
            );
        }

        $carrinho = DB::transaction(function () use ($request, $data, $produto, $isPack) {
            $carrinho = Carrinho::firstOrCreate(
                ['user_id' => $request->user()->id, 'pago' => false]
            );

            // Each pack is a new line; a repeated prato reuses its line
            $linha = $isPack
                ? $carrinho->linhas()->make(['pack_id' => $produto->id])
                : $carrinho->linhas()->firstOrNew(['prato_id' => $produto->id]);

            $linha->quantidade = ($linha->quantidade ?? 0) + $data['quantidade'];
            $linha->preco_unitario ??= $produto->preco;
            $linha->save();

            if ($isPack) {
                $linha->pratos()->createMany($data['pratos']);
            }

            $carrinho->atualizarTotal();

            return $carrinho;
        });

        return response()->json(['carrinho' => $carrinho->load('linhas.pratos')]);
    }

    public function destroy(Request $request, $id)
    {
        $carrinho = Carrinho::where('user_id', $request->user()->id)
            ->where('pago', false)
            ->firstOrFail();

        $carrinho->linhas()->findOrFail($id)->delete();
        $carrinho->atualizarTotal();

        return response()->json(['carrinho' => $carrinho->load('linhas')]);
    }
}
