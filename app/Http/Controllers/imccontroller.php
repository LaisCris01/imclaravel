<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class imccontroller extends Controller
{
    public function index(){

        $resultado=[
            "imc"=>"", 
            "faixa"=>""
        ];

        return view("imc.index")->with("resultado", $resultado);
    }
    public function store(request $request) {
        $data = $request->all();
        $peso = $data["peso"];
        $altura = $data["altura"];
        $nome = $data["nome"];

        $resultado = $this->calcularImc($peso, $altura);
        $resultado['nome'] = $nome;

        $resultado = $this->calcularImc($peso, $altura);

        $idFaixa = FaixaModel::where('categoria', $resultado["faixa"])
                                ->value('idfaixa');

        $imcModel = new ImcModel();

        $imcModel->nome = $nome;
        $imcModel->altura = $altura;
        $imcModel->peso = $peso;
        $imcModel->idFaixa = $idFaixa;
        $imcModel->idusers = 1;
    
        $imcModel->nome = save();

        return view('imc.index')->
        with('resultado', $resultado);
    }
    private function calcularImc($peso, $altura){
        $imc = $peso / ($altura ** 2);

        $resultado['imc'] = round ($imc, 2);

        switch (true) {
            case ($imc < 18.5):
                $resultado ['faixa'] = 'abaixo do peso';
                break;
            case ($imc >= 18.5 && $imc < 25):
                $resultado ['faixa'] = 'Peso Normal';
                break;
            case ($imc >= 25 && $imc < 30):
                $resultado ['faixa'] = 'Sobrepeso';
                break;
            case ($imc >= 30 && $imc < 35):
                $resultado ['faixa'] = 'Obesidade grau I';
                break;
            case ($imc >= 35 && $imc < 40):
                $resultado ['faixa'] = 'Obesidade grau II';
                break;
            case ($imc > 40):
                $resultado ['faixa'] = 'Obesidade grau III';
                break;
         }
         return $resultado;
    }
}
