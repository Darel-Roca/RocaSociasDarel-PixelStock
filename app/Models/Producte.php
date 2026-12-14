<?php

namespace App\Models;

use App\Enums\Plataforma;
use Illuminate\Database\Eloquent\Model;

class Producte extends Model
{
    protected $table = 'productes';
    protected $fillable =
        ['nom', 'email', 'departament'];
    protected function casts(): array
    {
        return ['plataforma' =>
            Plataforma::class];
    }
}
