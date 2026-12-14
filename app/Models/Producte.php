<?php

namespace App\Models;

use App\Enums\Plataforma;
use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Scalar\String_;
use Ramsey\Uuid\Type\Integer;

class Producte extends Model
{
    protected $table = 'productes';
    protected $fillable = [
        'id',
        'sku',
        'nom',
        'plataforma',
        'preu_venda'
    ];
    protected function casts(): array
    {
        return [
            'plataforma' => Plataforma::class
        ];
    }
}
