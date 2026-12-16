<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producte;
use App\Enums\Plataforma;

class CategoriaController extends Controller
{
    public function index()
    {
        $categories = Categoria::withCount('productes')->orderBy('nom')->get();
        return view('categories.index', compact('categories'));
    }
}
