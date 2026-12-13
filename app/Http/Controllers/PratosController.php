<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prato;

class PratosController extends Controller
{
    public function index()
    {
        return Prato::where('ativo', true)->with('ingredientes')->get();
    }

    public function show(Prato $prato)
    {
        return $prato->load('ingredientes');
    }
}
