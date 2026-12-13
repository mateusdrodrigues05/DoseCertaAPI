<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pack;

class PacksController extends Controller
{
    public function index()
    {
        return Pack::where('ativo', true)->get();
    }

    
}
