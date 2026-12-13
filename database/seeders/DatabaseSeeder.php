<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ingrediente;
use App\Models\Prato;
use App\Models\Pack;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $ingredientes = collect(['Tomate', 'Queijo', 'Massa', 'Frango', 'Arroz', 'Cebola'])
            ->map(fn ($n) => Ingrediente::create(['nome' => $n]));

        $pratos = collect([
            ['nome' => 'Massa com Frango', 'descricao' => 'Massa cremosa com frango grelhado'],
            ['nome' => 'Arroz de Tomate',  'descricao' => 'Arroz malandrinho de tomate'],
            ['nome' => 'Lasanha',          'descricao' => 'Lasanha de queijo e tomate'],
        ])->map(fn ($p) => Prato::create($p));

        $pratos[0]->ingredientes()->attach($ingredientes->whereIn('nome', ['Massa', 'Frango', 'Queijo'])->pluck('id'));
        $pratos[1]->ingredientes()->attach($ingredientes->whereIn('nome', ['Arroz', 'Tomate', 'Cebola'])->pluck('id'));
        $pratos[2]->ingredientes()->attach($ingredientes->whereIn('nome', ['Massa', 'Queijo', 'Tomate'])->pluck('id'));

        Pack::create(['nome' => 'Pack Pequeno', 'max_pratos' => 3,  'preco' => 25.00]);
        Pack::create(['nome' => 'Pack Médio',   'max_pratos' => 6,  'preco' => 45.00]);
        Pack::create(['nome' => 'Pack Grande',  'max_pratos' => 10, 'preco' => 70.00]);
    }
}
