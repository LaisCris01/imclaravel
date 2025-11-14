<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FaixasModel;

class Faixas extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            'abaixo',
            'normal',
            'obesidade grau I',
            'obesidade grau II',
            'obesidade grau III'
        ];
        foreach ($categorias as $categoria){
            FaixasModel::create([
                'categoria' => $categoria
            ]);
        }
    }
}
