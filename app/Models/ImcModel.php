<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\FaixasModel;

class ImcModel extends Model
{
    protected $table = 'imc';
    public $timestamps = false;

    public function Faixas()
    {
        return $this->belongsTo(FaixasModel::class, 'idFaixa');
    }
    
}
